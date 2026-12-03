<?php

namespace Tests\Feature;

use App\Events\AssignmentPublished;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EducationalPolishFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_uses_kampuslms_branding_and_absolute_login_link(): void
    {
        $response = $this->get('/', [
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'lms.example.test',
        ]);

        $response->assertOk()
            ->assertSee('KampusLMS')
            ->assertDontSee('EduKampus')
            ->assertSee('https://lms.example.test/login');
    }

    public function test_admin_can_store_and_update_nim_nip_with_uniqueness_validation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $existing = User::factory()->create(['role' => 'mahasiswa', 'nim_nip' => '20260001']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Mahasiswa Baru',
                'email' => 'mahasiswa.baru@kampuslms.test',
                'nim_nip' => '20260002',
                'password' => 'password-baru',
                'role' => 'mahasiswa',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'mahasiswa.baru@kampuslms.test')->firstOrFail();
        $this->assertSame('20260002', $user->nim_nip);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'email' => $user->email,
                'nim_nip' => '20260003',
                'role' => 'mahasiswa',
            ])
            ->assertRedirect(route('admin.users.show', $user));

        $this->assertDatabaseHas('users', ['id' => $user->id, 'nim_nip' => '20260003']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'NIM Duplikat',
                'email' => 'duplikat@kampuslms.test',
                'nim_nip' => $existing->nim_nip,
                'password' => 'password-baru',
                'role' => 'mahasiswa',
            ])
            ->assertSessionHasErrors('nim_nip');
    }

    public function test_validation_messages_use_indonesian_locale(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->post(route('admin.users.store'), []);

        $response->assertSessionHasErrors(['name', 'email', 'password', 'role']);
        $this->assertSame('nama wajib diisi.', session('errors')->first('name'));
        $this->assertSame('email wajib diisi.', session('errors')->first('email'));
    }

    public function test_api_assignment_store_and_publish_transition_dispatch_the_published_event(): void
    {
        Event::fake([AssignmentPublished::class]);

        $lecturer = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        $token = $lecturer->createToken('test')->plainTextToken;

        $created = $this->withToken($token)
            ->postJson('/api/v1/courses/'.$course->id.'/assignments', [
                'title' => 'Tugas API terbit',
                'instructions' => 'Kerjakan tugas.',
                'due_at' => now()->addDay()->toIso8601String(),
                'status' => 'published',
            ])
            ->assertCreated();

        Event::assertDispatchedTimes(AssignmentPublished::class, 1);

        $assignment = Assignment::query()->findOrFail($created->json('data.id'));
        $assignment->update(['status' => 'draft']);

        $this->withToken($token)
            ->patchJson('/api/v1/assignments/'.$assignment->id, ['status' => 'published'])
            ->assertOk();

        Event::assertDispatchedTimes(AssignmentPublished::class, 2);
    }

    public function test_api_assignment_deletion_cleans_up_submission_files(): void
    {
        Storage::fake('local');

        $lecturer = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        $assignment = Assignment::create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
            'title' => 'Tugas dengan berkas',
            'instructions' => 'Kerjakan.',
            'due_at' => now()->addDay(),
            'max_score' => 100,
            'allow_late' => true,
            'status' => 'published',
        ]);
        $path = 'submissions/'.$assignment->id.'/jawaban.pdf';
        Storage::disk('local')->put($path, 'jawaban');
        Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $student->id,
            'file_path' => $path,
            'original_name' => 'jawaban.pdf',
            'file_size' => 7,
            'submitted_at' => now(),
            'is_late' => false,
        ]);

        $this->withToken($lecturer->createToken('test')->plainTextToken)
            ->deleteJson('/api/v1/assignments/'.$assignment->id)
            ->assertNoContent();

        Storage::disk('local')->assertMissing($path);
        $this->assertDatabaseMissing('assignments', ['id' => $assignment->id]);
        $this->assertDatabaseMissing('submissions', ['assignment_id' => $assignment->id]);
    }

    public function test_admin_sees_submission_status_without_a_grading_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        $course->students()->attach($student);
        $assignment = Assignment::create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
            'title' => 'Tugas untuk dipantau admin',
            'instructions' => 'Kerjakan.',
            'due_at' => now()->addDay(),
            'max_score' => 100,
            'allow_late' => true,
            'status' => 'published',
        ]);
        Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $student->id,
            'file_path' => 'submissions/admin-view.pdf',
            'original_name' => 'admin-view.pdf',
            'file_size' => 10,
            'submitted_at' => now(),
            'is_late' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.mata-kuliah.assignments.scoped-show', [$course, $assignment]))
            ->assertOk()
            ->assertSee('menunggu penilaian dosen pengampu')
            ->assertDontSee('Simpan nilai');
    }
}
