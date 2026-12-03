<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Kesalahan Server</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 px-6 font-['Inter'] text-slate-800">
    <main class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
        <p class="text-sm font-semibold uppercase tracking-wide text-red-700">500</p>
        <h1 class="mt-3 text-3xl font-bold text-slate-900">Terjadi kesalahan pada server</h1>
        <p class="mt-3 text-slate-600">Permintaan Anda tidak dapat diproses saat ini. Silakan coba beberapa saat lagi. Jika masalah berlanjut, hubungi admin KampusLMS.</p>
        <a href="{{ route('home') }}" class="mt-8 inline-flex rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">Kembali ke beranda</a>
    </main>
</body>
</html>
