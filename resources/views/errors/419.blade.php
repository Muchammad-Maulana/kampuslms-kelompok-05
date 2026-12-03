<x-layout title="419 - Sesi Kedaluwarsa">
    <div class="flex min-h-[60vh] items-center justify-center">
        <div class="max-w-lg text-center">
            <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">419</p>
            <h1 class="mt-3 text-3xl font-bold text-slate-900">Sesi Anda telah berakhir</h1>
            <p class="mt-3 text-slate-600">Halaman terlalu lama dibuka atau token keamanan sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.</p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <button type="button" onclick="window.location.reload()" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">Muat ulang</button>
                <a href="{{ route('home') }}" class="rounded-lg border border-slate-300 px-4 py-2 font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
            </div>
        </div>
    </div>
</x-layout>
