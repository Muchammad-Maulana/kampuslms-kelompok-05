@props(['code', 'title', 'message'])

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} — {{ $title }} | KampusLMS</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 1.5rem; color: #0f172a; background: #f1f5f9; }
        main { width: min(100%, 34rem); padding: clamp(2rem, 7vw, 3.5rem); text-align: center; background: white; border: 1px solid #e2e8f0; border-radius: 1.5rem; box-shadow: 0 20px 50px rgb(15 23 42 / 8%); }
        .brand { margin: 0; color: #1d4ed8; font-size: .75rem; font-weight: 800; letter-spacing: .2em; text-transform: uppercase; }
        .code { margin: 1rem 0 0; color: #1d4ed8; font-size: clamp(4rem, 18vw, 7rem); font-weight: 900; line-height: 1; letter-spacing: -.08em; }
        h1 { margin: 1.25rem 0 0; font-size: clamp(1.5rem, 5vw, 2rem); }
        .message { margin: .75rem auto 0; max-width: 27rem; color: #475569; line-height: 1.7; }
        .actions { display: flex; flex-wrap: wrap; justify-content: center; gap: .75rem; margin-top: 2rem; }
        a { display: inline-flex; min-height: 2.75rem; align-items: center; justify-content: center; padding: .7rem 1rem; color: #1d4ed8; font-size: .9rem; font-weight: 700; text-decoration: none; border: 1px solid #cbd5e1; border-radius: .75rem; }
        a:hover { background: #eff6ff; }
        a.primary { color: white; background: #1d4ed8; border-color: #1d4ed8; }
        a.primary:hover { background: #1e40af; }
        a:focus-visible { outline: 3px solid #93c5fd; outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <p class="brand">KampusLMS</p>
        <p class="code" aria-hidden="true">{{ $code }}</p>
        <h1>{{ $title }}</h1>
        <p class="message">{{ $message }}</p>
        <nav class="actions" aria-label="Navigasi bantuan">
            <a class="primary" href="{{ route('home') }}">Kembali ke beranda</a>
            <a href="{{ route('login') }}">Masuk</a>
        </nav>
    </main>
</body>
</html>
