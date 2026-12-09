<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Jurusan PPLG</title>

    <style>
        :root {
            --teal-900: #064e4a;
            --teal-700: #078f87;
            --teal-200: #aed5d3;
            --ink: #16302e;
            --muted: #5d7573;
            --line: #d9e6e4;
            --bg: #f3f6f6;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: system-ui, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--ink);
            display: flex;
            flex-direction: column;
            min-height: 100vh;      /* body minimal setinggi layar */
        }

        /* Navbar */
        .navbar { background: var(--teal-700); }
        .navbar-isi {
            height: 60px;
            padding: 0 clamp(16px, 3vw, 48px);
            display: flex; align-items: center; justify-content: space-between;
        }
        .brand { color: #fff; font-weight: 800; text-decoration: none; }
        .menu { display: flex; gap: 6px; }
        .menu a {
            color: #fff; text-decoration: none; font-weight: 600;
            padding: 8px 14px; border-radius: 6px;
        }
        .menu a:hover { background: rgba(255,255,255,.18); }
        .menu a.aktif { background: #fff; color: var(--teal-900); }

        /* Konten mengisi sisa layar */
        main { flex: 1; display: flex; flex-direction: column; padding: clamp(14px, 2vw, 32px); }
        .halaman { flex: 1; display: flex; flex-direction: column; gap: 20px; }
        .kartu {
            background: #fff; border: 1px solid var(--line); border-radius: 12px;
            padding: clamp(18px, 2.5vw, 36px);
        }

        /* Avatar (dipakai di Data Guru dan About) */
        .avatar { flex: none; width: 88px; height: 88px; border-radius: 50%; display: grid; place-items: center; }
        .avatar svg { width: 60%; height: 60%; }

        footer {
            background: var(--teal-900); color: #bfe3df; font-size: .85rem;
            padding: 14px clamp(16px, 3vw, 48px);
            display: flex; justify-content: space-between; flex-wrap: wrap; gap: 6px;
        }
    </style>

    @stack('styles')
</head>
<body>
    <header class="navbar">
        <div class="navbar-isi">
            <a href="/dashboard" class="brand">Jurusan PPLG</a>
            <nav class="menu">
                <a href="/dashboard" class="{{ request()->is('dashboard') ? 'aktif' : '' }}">Dashboard</a>
                <a href="/guru"      class="{{ request()->is('guru') ? 'aktif' : '' }}">Data Guru</a>
                <a href="/about"     class="{{ request()->is('about') ? 'aktif' : '' }}">About</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <span>&copy; {{ date('Y') }} Jurusan PPLG</span>
        <span>Pengembangan Perangkat Lunak dan Gim</span>
    </footer>

    @stack('scripts')
</body>
</html>