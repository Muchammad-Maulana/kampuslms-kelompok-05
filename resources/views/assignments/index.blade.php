<x-layout title="Tugas {{ $course->name }}">
    <div class="mb-6 flex items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-700">{{ $course->code }}</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Daftar Tugas</h1>
        </div>
        <a href="{{ route(request()->routeIs('dosen.*') ? 'dosen.mata-kuliah.show' : (request()->routeIs('mahasiswa.*') ? 'mahasiswa.mata-kuliah.show' : 'admin.mata-kuliah.show'), $course) }}" class="text-sm font-semibold text-blue-700">Kembali ke mata kuliah</a>
        @can('create', [\App\Models\Assignment::class, $course])
            <a href="{{ route(auth()->user()->role . '.mata-kuliah.assignments.create', $course) }}" class="rounded-md bg-blue-700 px-3 py-2 text-sm font-semibold text-white">Tambah tugas</a>
        @endcan
    </div>
    @if ($assignments->isEmpty())
        <x-empty-state title="Belum ada tugas" message="Tugas yang diterbitkan dosen akan tampil di sini.">
            @can('create', [\App\Models\Assignment::class, $course])
                <a href="{{ route(auth()->user()->role . '.mata-kuliah.assignments.create', $course) }}" class="inline-flex rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Tambah Tugas</a>
            @endcan
        </x-empty-state>
    @else
        <div class="divide-y divide-slate-200 border-y border-slate-200">
            @foreach ($assignments as $assignment)
                @can('view', $assignment)
                    <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                        <a href="{{ route(request()->routeIs('dosen.*') ? 'dosen.assignments.show' : (request()->routeIs('mahasiswa.*') ? 'mahasiswa.assignments.show' : 'admin.assignments.show'), $assignment) }}" class="block hover:text-blue-700">
                            <h2 class="font-semibold text-slate-900">{{ $assignment->title }}</h2>
                            <p class="mt-1 text-sm text-slate-600">Batas {{ $assignment->due_at->translatedFormat('d M Y H:i') }} · {{ \App\Support\Labels::status($assignment->status) }}</p>
                        </a>
                        <div class="flex gap-3">
                            @can('update', $assignment)
                                <a href="{{ route(auth()->user()->role . '.assignments.edit', $assignment) }}" class="text-sm font-semibold text-blue-700">Edit</a>
                            @endcan
                            @can('delete', $assignment)
                                <form action="{{ route(auth()->user()->role . '.assignments.destroy', $assignment) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-semibold text-red-700">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @endcan
            @endforeach
        </div>
        <div class="mt-5">{{ $assignments->links() }}</div>
    @endif
</x-layout>
