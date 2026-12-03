<x-layout title="403 - Akses Ditolak">
    <div class="flex min-h-[60vh] items-center justify-center">
        <div class="max-w-lg text-center">
            <p class="text-sm font-semibold uppercase tracking-wide text-red-700">403</p>
            <h1 class="mt-3 text-3xl font-bold text-slate-900">Akses ditolak</h1>
            <p class="mt-3 text-slate-600">Anda tidak memiliki izin untuk membuka halaman ini. Jika merasa seharusnya berhak, hubungi admin KampusLMS.</p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">Ke Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">Masuk</a>
                @endauth
                <a href="{{ route('home') }}" class="rounded-lg border border-slate-300 px-4 py-2 font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
            </div>
        </div>
    </div>
</x-layout>
