<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Beranda Siswa — Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    
    <?php
        $routeNames = [
            'beranda'      => 'user.dashboard',            // dashboard siswa (halaman ini)
            'tulis'        => 'student.stories.create',     // form tulis cerita baru
            'notifikasi'   => 'student.notifications.index',// halaman notifikasi
            'profil'       => 'student.profile',            // profil & perkembangan
            'perkembangan' => 'student.profile',            // lihat perkembangan (sama dengan profil)
            'jadwal'       => 'student.schedules.index',    // daftar/detail jadwal konseling
            'cerita'       => 'student.stories.show',       // detail cerita (menerima id)
            'logout'       => 'logout',                     // route logout (method POST)
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        // Data (kirim dari controller; nilai di bawah hanyalah cadangan/contoh)
        $active   = $active ?? 'beranda';
        $nama     = $nama ?? (auth()->user()->name ?? 'Nadia Putri');
        $namaDepan = explode(' ', trim($nama))[0];
        $kelas    = $kelas ?? 'Siswa • PPLG XI-2';
        $tanggal  = $tanggal ?? 'Senin, 18 November 2024';

        $notifBaru   = $notifBaru ?? 2;
        $notifInfo   = $notifInfo ?? 'Penerimaan menunggu jawaban';
        $jadwalCount = $jadwalCount ?? 1;
        $jadwalInfo  = $jadwalInfo ?? 'Kamis, 21 November • 10.00';
        $ceritaCount = $ceritaCount ?? 3;
        $ceritaInfo  = $ceritaInfo ?? 'Identitasmu sesuai persetujuanmu';

        $ceritaTerbaru = $ceritaTerbaru ?? [
            ['id' => 1, 'judul' => 'Cemas menjelang persiapan PKL', 'meta' => 'PKL • 17 November 2024', 'status' => 'Ditanggapi'],
            ['id' => 2, 'judul' => 'Sulit fokus saat belajar',      'meta' => 'Akademik • 14 November 2024', 'status' => 'Diproses'],
        ];

        $jadwalTerdekat = $jadwalTerdekat ?? [
            'bulan' => 'Nov', 'tanggal' => '21',
            'judul' => 'Konseling lanjutan',
            'guru'  => 'Bersama Ibu Rina • Guru BK',
            'waktu' => '10.00–10.30 WIB',
            'ruang' => 'Ruang BK • Gedung utama',
        ];
    ?>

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

        .topbar .right { display: flex; align-items: center; gap: 22px; }

        .bell { color: var(--navy); }
        .bell svg { width: 16px; height: 16px; }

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
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 24px 28px;
            border-radius: 16px;
            background: linear-gradient(100deg, #e6ecfb 0%, #eef1fb 100%);
            border: 1px solid #dde5f7;
        }

        .hero .date { font-size: .5rem; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--muted); }
        .hero h2 { margin-top: 10px; font-size: 1.15rem; font-weight: 600; color: var(--navy); }
        .hero p { margin-top: 8px; font-size: .68rem; color: var(--muted); }

        .btn-dark {
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 36px;
            padding: 0 26px;
            border-radius: 8px;
            background: var(--navy);
            color: #fff;
            font-size: .68rem;
            font-weight: 600;
            transition: background .15s ease;
        }

        .btn-dark:hover { background: #26324f; }
        .btn-dark:focus-visible { outline: 2px solid #8fa3d6; outline-offset: 3px; }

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

        .stat { padding: 18px 20px 16px; }

        .stat .head { display: flex; align-items: center; gap: 10px; }

        .stat .ico {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: var(--soft);
            color: var(--navy);
        }

        .stat .ico svg { width: 14px; height: 14px; }
        .stat .label { font-size: .64rem; font-weight: 500; color: var(--text); }
        .stat .num { margin-top: 14px; font-size: 1.7rem; font-weight: 700; color: var(--navy); line-height: 1; }
        .stat .info { margin-top: 12px; font-size: .56rem; color: var(--muted); }

        /* Bottom panels */
        .panels {
            margin-top: 18px;
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 16px;
        }

        .panel { padding: 20px 22px 22px; }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .panel-head h3 { font-size: .9rem; font-weight: 700; color: var(--navy); }
        .panel-head a { font-size: .6rem; font-weight: 500; color: var(--text); }
        .panel-head a:hover { text-decoration: underline; }

        .story {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 0;
        }

        .story + .story { border-top: 1px solid #edf0f7; }

        .story .ico { color: var(--muted); }
        .story .ico svg { width: 14px; height: 14px; }
        .story .body { flex: 1; min-width: 0; }
        .story .judul { font-size: .7rem; font-weight: 600; color: var(--navy); }
        .story .meta { margin-top: 5px; font-size: .55rem; color: var(--muted); }

        .pill {
            flex: none;
            min-width: 76px;
            padding: 5px 12px;
            border-radius: 999px;
            background: #e6ebf6;
            text-align: center;
            font-size: .56rem;
            font-weight: 500;
            color: var(--navy);
        }

        .empty { padding: 18px 0; font-size: .66rem; color: var(--muted); }

        .schedule { display: flex; gap: 14px; align-items: center; margin-top: 8px; }

        .date-box {
            flex: none;
            width: 42px;
            padding: 6px 0;
            border-radius: 9px;
            background: var(--soft);
            text-align: center;
            color: var(--navy);
        }

        .date-box small { display: block; font-size: .5rem; font-weight: 600; text-transform: uppercase; }
        .date-box b { display: block; margin-top: 2px; font-size: 1.05rem; }

        .schedule strong { display: block; font-size: .72rem; color: var(--navy); }
        .schedule span { display: block; margin-top: 4px; font-size: .58rem; color: var(--muted); }

        .detail { margin-top: 18px; display: flex; flex-direction: column; gap: 12px; }
        .detail div { display: flex; align-items: center; gap: 10px; font-size: .62rem; color: var(--text); }
        .detail svg { width: 13px; height: 13px; color: var(--navy); }

        /* Responsive */
        @media (max-width: 980px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { display: none; }
            .panels { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .stats { grid-template-columns: 1fr; }
            .hero { flex-direction: column; align-items: flex-start; }
            .topbar .title { display: none; }
            .content { padding: 20px 16px 32px; }
        }

        /* Pop up notifikasi baru */
        .notif-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(47, 61, 94, .45);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 60;
        }
        .notif-modal-backdrop.is-open { display: flex; }
        .notif-modal {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(47, 61, 94, .2);
        }
        .notif-modal-head {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .notif-modal-ico {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #e9eefb;
            color: var(--navy);
            display: grid;
            place-items: center;
            flex: none;
        }
        .notif-modal h3 { font-size: .95rem; font-weight: 700; color: var(--navy); }
        .notif-modal p { margin-top: 10px; font-size: .7rem; line-height: 1.6; color: var(--muted); }
        .notif-modal-actions {
            margin-top: 18px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .notif-btn {
            padding: 9px 16px;
            border-radius: 10px;
            font-family: inherit;
            font-size: .68rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--navy);
        }
        .notif-btn.primary {
            background: var(--navy);
            border-color: var(--navy);
            color: #fff;
        }
        .notif-btn.primary:hover { background: #26324f; }

        /* Testimoni di Dashboard Siswa */
        .testi-card { margin-top: 18px; }
        .testi-alert-ok { margin-top: 12px; padding: 10px 14px; border-radius: 10px; background: #e4f3ea; color: #25613f; font-size: .7rem; font-weight: 500; }
        .testi-alert-err { margin-top: 12px; padding: 10px 14px; border-radius: 10px; background: #fbe3e3; color: #a63a3a; font-size: .7rem; font-weight: 500; }
        .testi-form { margin-top: 14px; display: flex; flex-direction: column; gap: 12px; }
        .testi-row { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; }
        .testi-form label { font-size: .68rem; font-weight: 600; color: var(--navy); }
        .testi-form select,
        .testi-form textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 12px;
            font-family: inherit;
            font-size: .72rem;
            color: var(--text);
            background: #fff;
        }
        .testi-form select { max-width: 220px; }
        .testi-form textarea { min-height: 82px; resize: vertical; }
        .testi-check { display: inline-flex; align-items: center; gap: 8px; font-size: .68rem; color: var(--muted); cursor: pointer; }
        .testi-actions { display: flex; justify-content: flex-end; }
        .testi-submit {
            padding: 9px 18px;
            border-radius: 10px;
            border: 0;
            background: var(--navy);
            color: #fff;
            font-family: inherit;
            font-size: .7rem;
            font-weight: 600;
            cursor: pointer;
        }
        .testi-submit:hover { background: #26324f; }
        .testi-lock {
            margin-top: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #f5f7fc;
            font-size: .68rem;
            line-height: 1.6;
            color: var(--muted);
        }
    </style>
</head>
<body>
<div class="app">

    
    <aside class="sidebar">
        <a href="<?php echo e($url('beranda')); ?>" class="brand">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.700 7.100L4 20.500l1.400-4.600A8 8 0 1 1 21 12z"/></svg>
            Dengar.id
        </a>

        <div class="nav-label">Ruang Siswa</div>

        <nav class="nav" aria-label="Menu siswa">
            <a href="<?php echo e($url('beranda')); ?>" class="<?php echo e($active === 'beranda' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                Beranda
            </a>
            <a href="<?php echo e($url('tulis')); ?>" class="<?php echo e($active === 'tulis' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.500 3.500a2.100 2.100 0 0 1 3 3L7 19l-4 1 1-4L16.500 3.500z"/></svg>
                Tulis Cerita
            </a>
            <a href="<?php echo e($url('notifikasi')); ?>" class="<?php echo e($active === 'notifikasi' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.700 21a2 2 0 0 1-3.400 0"/></svg>
                Notifikasi
            </a>
            <a href="<?php echo e($url('profil')); ?>" class="<?php echo e($active === 'profil' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                Profil &amp; Perkembangan
            </a>
        </nav>

        <div class="safe-card">
            <div class="ico">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.500-3.300 8-8 9-4.700-1-8-4.500-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
            </div>
            <strong>Aman untuk bercerita</strong>
            <p>Identitasmu hanya dibagikan setelah kamu menyetujuinya.</p>
        </div>

        <form method="POST" action="<?php echo e($url('logout')); ?>" class="logout-form">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                Keluar
            </button>
        </form>
    </aside>

    
    <div class="main">

        <header class="topbar">
            <span class="title">Ruang konseling siswa</span>

            <div class="right">
                <a href="<?php echo e($url('notifikasi')); ?>" class="bell" aria-label="Notifikasi">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.700 21a2 2 0 0 1-3.400 0"/></svg>
                </a>

                <a href="<?php echo e($url('profil')); ?>" class="profile">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                    <span>
                        <strong><?php echo e($nama); ?></strong>
                        <small><?php echo e($kelas); ?></small>
                    </span>
                </a>
            </div>
        </header>

        <main class="content">
            <h1 class="page-title">Beranda</h1>
            <p class="page-sub">Ruang aman untuk cerita dan langkah kecilmu.</p>

            
            <section class="hero">
                <div>
                    <div class="date"><?php echo e($tanggal); ?></div>
                    <h2>Halo, <?php echo e($namaDepan); ?>. Apa kabarmu hari ini?</h2>
                    <p>Tak apa jika harimu terasa berat. Di sini, ceritamu selalu punya ruang.</p>
                </div>
                <a href="<?php echo e($url('tulis')); ?>" class="btn-dark">Tulis Cerita</a>
            </section>

            
            <section class="stats" aria-label="Ringkasan">
                <article class="card stat">
                    <div class="head">
                        <span class="ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.700 21a2 2 0 0 1-3.400 0"/></svg>
                        </span>
                        <span class="label">Notifikasi baru</span>
                    </div>
                    <div class="num"><?php echo e($notifBaru); ?></div>
                    <div class="info"><?php echo e($notifInfo); ?></div>
                </article>

                <article class="card stat">
                    <div class="head">
                        <span class="ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>
                        </span>
                        <span class="label">Jadwal konseling</span>
                    </div>
                    <div class="num"><?php echo e($jadwalCount); ?></div>
                    <div class="info"><?php echo e($jadwalInfo); ?></div>
                </article>

                <article class="card stat">
                    <div class="head">
                        <span class="ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.700 7.100L4 20.500l1.400-4.600A8 8 0 1 1 21 12z"/></svg>
                        </span>
                        <span class="label">Cerita terkirim</span>
                    </div>
                    <div class="num"><?php echo e($ceritaCount); ?></div>
                    <div class="info"><?php echo e($ceritaInfo); ?></div>
                </article>
            </section>

            
            <section class="panels">

                <article class="card panel">
                    <div class="panel-head">
                        <h3>Cerita terbarumu</h3>
                        <a href="<?php echo e($url('perkembangan')); ?>">Lihat perkembangan</a>
                    </div>

                    <?php $__empty_1 = true; $__currentLoopData = $ceritaTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e($url('cerita', $c['id'])); ?>" class="story">
                            <span class="ico">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.700 7.100L4 20.500l1.400-4.600A8 8 0 1 1 21 12z"/></svg>
                            </span>
                            <span class="body">
                                <span class="judul"><?php echo e($c['judul']); ?></span>
                                <span class="meta" style="display:block"><?php echo e($c['meta']); ?></span>
                            </span>
                            <span class="pill"><?php echo e($c['status']); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="empty">Belum ada cerita. Mulai dengan satu cerita kecil.</p>
                    <?php endif; ?>
                </article>

                <article class="card panel">
                    <div class="panel-head">
                        <h3>Jadwal terdekat</h3>
                    </div>

                    <?php if($jadwalTerdekat): ?>
                        <a href="<?php echo e($url('jadwal')); ?>" class="schedule">
                            <span class="date-box">
                                <small><?php echo e($jadwalTerdekat['bulan']); ?></small>
                                <b><?php echo e($jadwalTerdekat['tanggal']); ?></b>
                            </span>
                            <span>
                                <strong><?php echo e($jadwalTerdekat['judul']); ?></strong>
                                <span><?php echo e($jadwalTerdekat['guru']); ?></span>
                            </span>
                        </a>

                        <div class="detail">
                            <div>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                <?php echo e($jadwalTerdekat['waktu']); ?>

                            </div>
                            <div>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                                <?php echo e($jadwalTerdekat['ruang']); ?>

                            </div>
                        </div>
                    <?php else: ?>
                        <p class="empty">Belum ada jadwal konseling.</p>
                    <?php endif; ?>
                </article>

            </section>

            
            <article class="card panel testi-card" aria-label="Testimoni siswa">
                <div class="panel-head">
                    <h3>Bagikan Tanggapanmu</h3>
                    <span style="font-size:.62rem; color:var(--muted);">Tampil di halaman utama Dengar.id</span>
                </div>

                <?php if(session('success')): ?>
                    <div class="testi-alert-ok" role="status"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="testi-alert-err" role="alert"><?php echo e(session('error')); ?></div>
                <?php endif; ?>
                <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="testi-alert-err" role="alert"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <?php if($hasProgress ?? false): ?>
                    <form method="POST" action="<?php echo e(route('student.testimonials.store')); ?>" class="testi-form">
                        <?php echo csrf_field(); ?>
                        <div class="testi-row">
                            <div>
                                <label for="rating" style="display:block; margin-bottom:4px;">Penilaian</label>
                                <select id="rating" name="rating">
                                    <option value="5" selected>★★★★★ (5 - Sangat Membantu)</option>
                                    <option value="4">★★★★☆ (4 - Membantu)</option>
                                    <option value="3">★★★☆☆ (3 - Cukup)</option>
                                    <option value="2">★★☆☆☆ (2 - Kurang)</option>
                                    <option value="1">★☆☆☆☆ (1 - Perlu Perbaikan)</option>
                                </select>
                            </div>
                            <label class="testi-check" style="margin-top:16px;">
                                <input type="hidden" name="is_anonymous" value="0">
                                <input type="checkbox" name="is_anonymous" value="1" checked>
                                Tampilkan sebagai <strong>Siswa Anonim</strong>
                            </label>
                        </div>

                        <div>
                            <label for="testi_content" style="display:block; margin-bottom:6px;">Ceritakan pengalaman konselingmu</label>
                            <textarea id="testi_content" name="content" maxlength="500" placeholder="Bagaimana pengalamanmu setelah berkonsultasi langsung dengan Guru BK melalui Dengar.id?" required><?php echo e(old('content')); ?></textarea>
                        </div>

                        <div class="testi-actions">
                            <button type="submit" class="testi-submit">Kirim Testimoni</button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="testi-lock">
                        Fitur testimoni akan terbuka setelah kamu mengikuti sesi konseling langsung dan memiliki minimal <strong>1 catatan progress</strong> dari Guru BK.
                    </div>
                <?php endif; ?>
            </article>
        </main>
    </div>
</div>

<?php if(($notifBaru ?? 0) > 0): ?>
<div class="notif-modal-backdrop is-open" id="notifPopup" role="dialog" aria-modal="true" aria-labelledby="notifPopupTitle">
    <div class="notif-modal">
        <div class="notif-modal-head">
            <span class="notif-modal-ico">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
            </span>
            <h3 id="notifPopupTitle">Notifikasi Baru</h3>
        </div>
        <p>Kamu memiliki <strong><?php echo e($notifBaru); ?></strong> notifikasi baru yang belum dibaca. Silakan cek halaman notifikasi untuk melihat detailnya.</p>
        <div class="notif-modal-actions">
            <button type="button" class="notif-btn" id="closeNotifPopup">Nanti Saja</button>
            <a href="<?php echo e($url('notifikasi')); ?>" class="notif-btn primary">Lihat Notifikasi</a>
        </div>
    </div>
</div>
<script>
    (function () {
        var popup = document.getElementById('notifPopup');
        var btnClose = document.getElementById('closeNotifPopup');
        if (!popup) return;
        function closePopup() { popup.classList.remove('is-open'); }
        btnClose.addEventListener('click', closePopup);
        popup.addEventListener('click', function (e) {
            if (e.target === popup) closePopup();
        });
    })();
</script>
<?php endif; ?>
</body>
</html>
<?php /**PATH C:\dengar-id\resources\views/student/dashboard.blade.php ENDPATH**/ ?>