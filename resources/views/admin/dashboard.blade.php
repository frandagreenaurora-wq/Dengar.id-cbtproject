<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Beranda Admin — Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{--
    ==========================================================
    TEMPEL ROUTE DI SINI
    ----------------------------------------------------------
    Isi nama route Laravel kamu di array di bawah ini.
    Selama route belum dibuat, link otomatis jadi "#"
    sehingga halaman tidak error.
    ==========================================================
    --}}
    @php
        $routeNames = [
            'beranda'  => 'admin.dashboard',            // halaman ini (GET)
            'siswa'    => 'admin.students.index',       // data siswa
            'konselor' => 'admin.counselors.index',     // data konselor
            'kategori' => 'admin.story-categories.index', // kategori cerita
            'profil'   => 'admin.dashboard',            // profil admin (belum ada halaman terpisah)
            'logout'   => 'logout',                     // route logout (method POST)
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        // ---------- Data (kirim dari controller; nilai di bawah hanyalah cadangan/contoh) ----------
        $active  = $active ?? 'beranda';
        $nama    = $nama ?? (auth()->user()->name ?? 'Admin');
        $jabatan = $jabatan ?? 'Admin sekolah';
        $sapaan  = $sapaan ?? 'Ibu Dewi';
        $sekolah = $sekolah ?? 'SMK Wikrama Bogor';

        $totalSiswa    = $totalSiswa ?? 6;

        $totalKonselor = $totalKonselor ?? 3;

        $kategoriList  = $kategoriList ?? ['Akademik', 'PKL', 'Pertemanan'];
        $totalKategori = $totalKategori ?? count($kategoriList);
    @endphp

    <style>
        :root {
            --navy: #2f3d5e;
            --text: #3a4663;
            --muted: #6b7794;
            --bg: #eef2fa;
            --card: #ffffff;
            --soft: #e9eefb;
            --border: #e3e8f3;
            --active: #dfe7fa;
            --sans: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--sans);
            color: var(--text);
            background: var(--bg);
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        svg { display: block; flex: none; }

        .app {
            display: grid;
            grid-template-columns: 224px 1fr;
            min-height: 100vh;
        }

        /* ---------- Sidebar ---------- */
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 22px 18px 20px;
            background: #fff;
            border-right: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 0 4px;
            font-weight: 700;
            font-size: 1.02rem;
            color: var(--navy);
        }

        .brand svg { width: 18px; height: 18px; }

        .nav-label {
            margin: 28px 4px 10px;
            font-size: .58rem;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .nav { display: flex; flex-direction: column; gap: 4px; }

        .nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 10px;
            font-size: .72rem;
            font-weight: 500;
            color: var(--text);
            transition: background .15s ease;
        }

        .nav a svg { width: 15px; height: 15px; }
        .nav a:hover { background: #f3f6fc; }
        .nav a.is-active { background: var(--active); color: var(--navy); font-weight: 600; }
        .nav a:focus-visible { outline: 2px solid #8fa3d6; }

        .safe-card {
            margin-top: auto;
            padding: 16px 14px;
            border-radius: 12px;
            background: var(--soft);
        }

        .safe-card .ico {
            width: 26px;
            height: 26px;
            margin-bottom: 10px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #d8e1f8;
            color: var(--navy);
        }

        .safe-card .ico svg { width: 13px; height: 13px; }
        .safe-card strong { display: block; font-size: .7rem; color: var(--navy); }
        .safe-card p { margin-top: 5px; font-size: .58rem; line-height: 1.6; color: var(--muted); }

        .logout-form {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            font-family: var(--sans);
            font-size: .72rem;
            font-weight: 500;
            color: var(--text);
            cursor: pointer;
        }

        .logout-btn svg { width: 15px; height: 15px; }
        .logout-btn:hover { background: #f3f6fc; }
        .logout-btn:focus-visible { outline: 2px solid #8fa3d6; }

        /* ---------- Main ---------- */
        .main { min-width: 0; display: flex; flex-direction: column; }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            height: 62px;
            background: #fff;
            border-bottom: 1px solid var(--border);
        }

        .topbar .title { font-size: .68rem; color: var(--text); }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 146px;
            padding: 8px 12px;
            border-radius: 10px;
            background: #eef2fa;
        }

        .profile svg { width: 14px; height: 14px; color: var(--navy); }
        .profile strong { display: block; font-size: .64rem; color: var(--navy); }
        .profile small { display: block; margin-top: 2px; font-size: .5rem; color: var(--muted); }

        .content { padding: 28px 28px 40px; max-width: 1000px; width: 100%; }

        .page-title { font-size: 1.4rem; font-weight: 700; color: var(--navy); }
        .page-sub { margin-top: 6px; font-size: .7rem; color: var(--muted); }

        /* Hero */
        .hero {
            margin-top: 22px;
            padding: 26px 28px 24px;
            border-radius: 16px;
            background: linear-gradient(100deg, #e6ecfb 0%, #eef1fb 100%);
            border: 1px solid #dde5f7;
        }

        .hero h2 { font-size: 1.15rem; font-weight: 600; color: var(--navy); }
        .hero p { margin-top: 12px; font-size: .68rem; color: var(--muted); }
        .hero .school { margin-top: 14px; font-size: .56rem; font-weight: 500; color: var(--navy); }

        /* Stats */
        .stats {
            margin-top: 18px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .card {
            background: var(--card);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(47, 61, 94, .04), 0 6px 18px rgba(47, 61, 94, .04);
        }

        .stat {
            display: flex;
            flex-direction: column;
            padding: 18px 20px 16px;
        }

        .stat .top { display: flex; align-items: flex-start; gap: 12px; }

        .stat .ico {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: var(--soft);
            border: 1px solid #dbe3f6;
            color: var(--navy);
        }

        .stat .ico svg { width: 14px; height: 14px; }
        .stat .label { font-size: .62rem; font-weight: 500; color: var(--text); }
        .stat .num { margin-top: 6px; font-size: 1.7rem; font-weight: 700; color: var(--navy); line-height: 1; }
        .stat .info { margin-top: 18px; font-size: .55rem; color: var(--muted); }

        /* Responsive */
        @media (max-width: 980px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { display: none; }
        }

        @media (max-width: 640px) {
            .stats { grid-template-columns: 1fr; }
            .topbar .title { display: none; }
            .topbar { justify-content: flex-end; }
            .content { padding: 20px 16px 32px; }
        }
    </style>
</head>
<body>
<div class="app">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="sidebar">
        <a href="{{ $url('beranda') }}" class="brand">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.700 7.100L4 20.500l1.400-4.600A8 8 0 1 1 21 12z"/></svg>
            Dengar.id
        </a>

        <div class="nav-label">Ruang Admin</div>

        <nav class="nav" aria-label="Menu admin">
            <a href="{{ $url('beranda') }}" class="{{ $active === 'beranda' ? 'is-active' : '' }}" aria-current="{{ $active === 'beranda' ? 'page' : 'false' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                Beranda
            </a>
            <a href="{{ $url('siswa') }}" class="{{ $active === 'siswa' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.500"/><path d="M2.500 20c0-3.500 2.900-5.500 6.500-5.500s6.500 2 6.500 5.500"/><path d="M16 4.500a3.500 3.500 0 0 1 0 7"/><path d="M18 14.800c2.100.7 3.500 2.500 3.500 5.200"/></svg>
                Data Siswa
            </a>
            <a href="{{ $url('konselor') }}" class="{{ $active === 'konselor' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                Data Konselor
            </a>
            <a href="{{ $url('kategori') }}" class="{{ $active === 'kategori' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.600 13.400l-7.200 7.200a2 2 0 0 1-2.800 0L3 13V3h10l7.600 7.600a2 2 0 0 1 0 2.800z"/><circle cx="7.500" cy="7.500" r="1.200"/></svg>
                Kategori Cerita
            </a>
        </nav>

        <div class="safe-card">
            <div class="ico">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.500-3.300 8-8 9-4.700-1-8-4.500-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
            </div>
            <strong>Akses sesuai peran</strong>
            <p>Admin mengelola data akun, bukan membaca isi cerita siswa.</p>
        </div>

        <form method="POST" action="{{ $url('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                Keluar
            </button>
        </form>
    </aside>

    {{-- ================= MAIN ================= --}}
    <div class="main">

        <header class="topbar">
            <span class="title">Administrasi sekolah</span>

            <a href="{{ $url('profil') }}" class="profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                <span>
                    <strong>{{ $nama }}</strong>
                    <small>{{ $jabatan }}</small>
                </span>
            </a>
        </header>

        <main class="content">
            <h1 class="page-title">Beranda</h1>
            <p class="page-sub">Kelola data sekolah dengan rapi, aman, dan terpusat.</p>

            {{-- Hero --}}
            <section class="hero">
                <h2>{{ $sapaan }}</h2>
                <p>Pastikan setiap siswa dan konselor memiliki akses ke ruang yang aman.</p>
                <div class="school">{{ $sekolah }}</div>
            </section>

            {{-- Statistik --}}
            <section class="stats" aria-label="Ringkasan">
                <a href="{{ $url('siswa') }}" class="card stat">
                    <div class="top">
                        <span class="ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.500"/><path d="M2.500 20c0-3.500 2.900-5.500 6.500-5.500s6.500 2 6.500 5.500"/><path d="M16 4.500a3.500 3.500 0 0 1 0 7"/><path d="M18 14.800c2.100.7 3.500 2.500 3.500 5.200"/></svg>
                        </span>
                        <div>
                            <div class="label">Total siswa</div>
                            <div class="num">{{ $totalSiswa }}</div>
                        </div>
                    </div>
                    <div class="info">Total siswa terdaftar</div>
                </a>

                <a href="{{ $url('konselor') }}" class="card stat">
                    <div class="top">
                        <span class="ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                        </span>
                        <div>
                            <div class="label">Total konselor</div>
                            <div class="num">{{ $totalKonselor }}</div>
                        </div>
                    </div>
                    <div class="info">Total konselor terdaftar</div>
                </a>

                <a href="{{ $url('kategori') }}" class="card stat">
                    <div class="top">
                        <span class="ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.600 13.400l-7.200 7.200a2 2 0 0 1-2.800 0L3 13V3h10l7.600 7.600a2 2 0 0 1 0 2.800z"/><circle cx="7.500" cy="7.500" r="1.200"/></svg>
                        </span>
                        <div>
                            <div class="label">Kategori cerita</div>
                            <div class="num">{{ $totalKategori }}</div>
                        </div>
                    </div>
                    <div class="info">{{ implode(', ', $kategoriList) }}</div>
                </a>
            </section>
        </main>
    </div>
</div>
</body>
</html>
