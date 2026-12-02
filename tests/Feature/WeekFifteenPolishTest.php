<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeekFifteenPolishTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_course_list_explains_what_the_student_should_expect(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($student)
            ->get(route('mahasiswa.mata-kuliah.index'))
            ->assertOk()
            ->assertSee('Belum ada mata kuliah.')
            ->assertSee('Mata kuliah yang tersedia untuk akun Anda akan muncul di sini.');
    }

    public function test_admin_empty_course_list_offers_a_create_action(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.mata-kuliah.index'))
            ->assertOk()
            ->assertSee('Belum ada mata kuliah.')
            ->assertSee('Tambah mata kuliah');
    }

    public function test_empty_assignment_list_shows_a_clear_message(): void
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);

        $this->actingAs($lecturer)
            ->get(route('dosen.mata-kuliah.assignments.index', $course))
            ->assertOk()
            ->assertSee('Belum ada tugas')
            ->assertSee('Tugas yang tersedia untuk mata kuliah ini akan muncul di sini.');
    }

    public function test_empty_material_list_offers_an_action_to_the_course_lecturer(): void
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);

        $this->actingAs($lecturer)
            ->get(route('dosen.mata-kuliah.materials.index', $course))
            ->assertOk()
            ->assertSee('Belum ada materi.')
            ->assertSee('Tambah materi');
    }

    public function test_unknown_url_returns_the_custom_not_found_page(): void
    {
        $this->get('/halaman-yang-tidak-terdaftar')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Kembali ke beranda');
    }

    public function test_forbidden_route_uses_the_custom_access_denied_page(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($student)
            ->get('/admin/users')
            ->assertForbidden()
            ->assertSee('Akses ditolak')
            ->assertSee('Kembali ke beranda');
    }

    public function test_session_and_server_error_pages_are_generic_and_do_not_expose_debug_details(): void
    {
        $this->view('errors.419')
            ->assertSee('Sesi berakhir')
            ->assertSee('Muat ulang halaman');

        $this->view('errors.500')
            ->assertSee('Terjadi gangguan')
            ->assertSee('Detail teknis tidak ditampilkan demi keamanan.');
    }
}
