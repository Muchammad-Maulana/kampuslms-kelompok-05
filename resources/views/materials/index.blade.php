<x-layout title="Materi {{ $course->name }}">
    <div class="mb-6 flex items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-blue-700">{{ $course->code }}</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Materi Pembelajaran</h1>
        </div>
        <a href="{{ route(request()->routeIs('dosen.*') ? 'dosen.mata-kuliah.show' : (request()->routeIs('mahasiswa.*') ? 'mahasiswa.mata-kuliah.show' : 'admin.mata-kuliah.show'), $course) }}" class="text-sm font-semibold text-blue-700">Kembali ke mata kuliah</a>
        @can('create', [\App\Models\Material::class, $course])
            <a href="{{ route(auth()->user()->role . '.mata-kuliah.materials.create', $course) }}" class="rounded-md bg-blue-700 px-3 py-2 text-sm font-semibold text-white">Tambah materi</a>
        @endcan
    </div>
    @if ($materials->isEmpty())
        <x-empty-state title="Belum ada materi" message="Materi berupa tautan atau berkas yang diunggah dosen akan tampil di sini.">
            @can('create', [\App\Models\Material::class, $course])
                <a href="{{ route(auth()->user()->role . '.mata-kuliah.materials.create', $course) }}" class="inline-flex rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Tambah Materi</a>
            @endcan
        </x-empty-state>
    @else
        <div class="divide-y divide-slate-200 border-y border-slate-200">
            @foreach ($materials as $material)
                @can('view', $material)
                    <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                        <a href="{{ route(request()->routeIs('dosen.*') ? 'dosen.materials.show' : (request()->routeIs('mahasiswa.*') ? 'mahasiswa.materials.show' : 'admin.materials.show'), $material) }}" class="block hover:text-blue-700">
                            <h2 class="font-semibold text-slate-900">{{ $material->title }}</h2>
                            <p class="mt-1 text-sm text-slate-600">{{ $material->description ?: \App\Support\Labels::materialType($material->type) }} · {{ $material->uploader->name }}</p>
                        </a>
                        <div class="flex gap-3">
                            @can('update', $material)
                                <a href="{{ route(auth()->user()->role . '.materials.edit', $material) }}" class="text-sm font-semibold text-blue-700">Edit</a>
                            @endcan
                            @can('delete', $material)
                                <form action="{{ route(auth()->user()->role . '.materials.destroy', $material) }}" method="POST" class="inline">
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
        <div class="mt-5">{{ $materials->links() }}</div>
    @endif
</x-layout>
