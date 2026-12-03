<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'KampusLMS') }} — Portal Akademik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
</head>
<body class="min-h-screen bg-slate-50 font-['Inter'] text-slate-800">
    <header class="border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-lg font-bold text-white shadow">K</span>
                <span>
                    <span class="block text-lg font-extrabold text-slate-900">KampusLMS</span>
                    <span class="block text-[10px] uppercase tracking-widest text-slate-400">Portal Akademik</span>
                </span>
            </a>
            <nav class="flex items-center gap-3 text-sm font-semibold">
                <a href="{{ route('tentang') }}" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 sm:inline-flex">Tentang</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Ke Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <section class="mx-auto grid max-w-6xl gap-10 px-6 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:py-24">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-blue-800">
                    <span class="material-symbols-outlined text-base">school</span>
                    Sistem Manajemen Pembelajaran
                </span>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                    Satu portal untuk seluruh aktivitas perkuliahan.
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600">
                    KampusLMS membantu admin, dosen, dan mahasiswa mengelola mata kuliah, materi, tugas, pengumpulan, nilai, serta notifikasi dalam satu tempat yang rapi dan aman.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white shadow hover:bg-blue-700">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white shadow hover:bg-blue-700">Masuk ke Portal</a>
                    @endauth
                    <a href="{{ route('tentang') }}" class="rounded-xl border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 hover:bg-slate-50">Tentang KampusLMS</a>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Ringkasan Peran</p>
                        <p class="mt-1 text-lg font-bold text-slate-900">Akses sesuai kebutuhan</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <span class="material-symbols-outlined">verified_user</span>
                    </span>
                </div>
                <ul class="mt-4 space-y-3">
                    <li class="flex gap-3 rounded-xl bg-slate-50 p-4">
                        <span class="material-symbols-outlined text-blue-700">admin_panel_settings</span>
                        <div><p class="font-semibold text-slate-900">Admin</p><p class="text-sm text-slate-600">Kelola akun, mata kuliah, dan pendaftaran mahasiswa.</p></div>
                    </li>
                    <li class="flex gap-3 rounded-xl bg-slate-50 p-4">
                        <span class="material-symbols-outlined text-blue-700">menu_book</span>
                        <div><p class="font-semibold text-slate-900">Dosen</p><p class="text-sm text-slate-600">Unggah materi, terbitkan tugas, dan nilai pengumpulan.</p></div>
                    </li>
                    <li class="flex gap-3 rounded-xl bg-slate-50 p-4">
                        <span class="material-symbols-outlined text-blue-700">school</span>
                        <div><p class="font-semibold text-slate-900">Mahasiswa</p><p class="text-sm text-slate-600">Ikuti mata kuliah, kumpulkan tugas, dan pantau nilai.</p></div>
                    </li>
                </ul>
            </div>
        </section>

        <section class="border-y border-slate-200 bg-white">
            <div class="mx-auto grid max-w-6xl gap-5 px-6 py-14 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 p-5">
                    <span class="material-symbols-outlined text-blue-700">menu_book</span>
                    <h2 class="mt-3 font-bold text-slate-900">Mata Kuliah dan Materi</h2>
                    <p class="mt-1 text-sm text-slate-600">Materi berupa tautan atau berkas privat yang hanya dapat diunduh pengguna berhak.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-5">
                    <span class="material-symbols-outlined text-blue-700">assignment</span>
                    <h2 class="mt-3 font-bold text-slate-900">Tugas dan Pengumpulan</h2>
                    <p class="mt-1 text-sm text-slate-600">Batas waktu, pengumpulan terlambat, dan penggantian berkas ditangani di server.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-5">
                    <span class="material-symbols-outlined text-blue-700">grade</span>
                    <h2 class="mt-3 font-bold text-slate-900">Nilai dan Peringkat</h2>
                    <p class="mt-1 text-sm text-slate-600">Rekap nilai per mata kuliah serta papan peringkat ketepatan pengumpulan.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-5">
                    <span class="material-symbols-outlined text-blue-700">notifications</span>
                    <h2 class="mt-3 font-bold text-slate-900">Notifikasi</h2>
                    <p class="mt-1 text-sm text-slate-600">Pemberitahuan tugas terbit dan nilai tersedia melalui antrean database.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-6 py-8 text-sm text-slate-500">
        <p>&copy; {{ date('Y') }} KampusLMS — Kelompok 05.</p>
        <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:underline">Masuk ke portal</a>
    </footer>
</body>
</html>
