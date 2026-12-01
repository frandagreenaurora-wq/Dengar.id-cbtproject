<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Beranda Konselor — Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    
    <?php
        $routeNames = [
            'beranda'    => 'counselor.dashboard',      // halaman ini (GET)
            'kotakMasuk' => 'counselor.stories.index', // kotak masuk cerita
            'jadwal'     => 'counselor.schedules.index',// jadwal konseling
            'profil'     => 'counselor.profile',      // profil akun (belum ada halaman terpisah)
            'cerita'     => 'counselor.stories.show',   // detail cerita (menerima id)
            'jadwalShow' => 'counselor.schedules.index',// detail jadwal (belum ada; arahkan ke daftar)
            'logout'     => 'logout',                   // route logout (method POST)
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        // ---------- Data (kirim dari controller; nilai di bawah hanyalah cadangan/contoh) ----------
        $active   = $active ?? 'beranda';
        $nama     = $nama ?? (auth()->user()->name ?? 'Rina Wulandari');
        $jabatan  = $jabatan ?? 'Guru BK';
        $sapaan   = $sapaan ?? 'Ibu Rina';

        $jam    = now()->hour;
        $salam  = $salam ?? ($jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam')));
        $tanggal = $tanggal ?? 'Senin, 18 November 2024';

        $ceritaMasuk     = $ceritaMasuk ?? 3;
        $ceritaMasukInfo = $ceritaMasukInfo ?? 'Cerita dalam kotak masuk';
        $tindakLanjut     = $tindakLanjut ?? 1;
        $tindakLanjutInfo = $tindakLanjutInfo ?? 'Menunggu persetujuan identitas';
        $jadwalCount     = $jadwalCount ?? 2;
        $jadwalInfo      = $jadwalInfo ?? 'Pertemuan mendatang di Ruang BK';

        /*
         * Item "Cerita yang perlu perhatian":
         *  id, judul, kode (mis. C-023), kategori, status ('menunggu' | 'ditolak' | 'diproses' | 'ditanggapi')
         */
        $ceritaPerhatian = $ceritaPerhatian ?? [
            ['id' => 23, 'judul' => 'Cemas menjelang persiapan PKL', 'kode' => 'C-023', 'kategori' => 'PKL',       'status' => 'menunggu'],
            ['id' => 22, 'judul' => 'Sulit fokus saat belajar',      'kode' => 'C-022', 'kategori' => 'Akademik',  'status' => 'ditolak'],
        ];

        $statusLabel = [
            'menunggu'   => 'Menunggu',
            'ditolak'    => 'Ditolak',
            'diproses'   => 'Diproses',
            'ditanggapi' => 'Ditanggapi',
        ];

        $jadwalTerdekat = $jadwalTerdekat ?? [
            'id'      => 1,
            'tanggal' => '21 November 2024',
            'siswa'   => 'Nadia Putri',
            'topik'   => 'Pendampingan pengelolaan kecemasan',
            'ruang'   => 'Ruang BK',
            'catatan' => 'Identitas dibuka dengan persetujuan siswa.',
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
            padding: 24px 28px 22px;
            border-radius: 16px;
            background: linear-gradient(100deg, #e6ecfb 0%, #eef1fb 100%);
            border: 1px solid #dde5f7;
        }

        .hero h2 { font-size: 1.15rem; font-weight: 600; color: var(--navy); }
        .hero p { margin-top: 10px; font-size: .68rem; color: var(--muted); }

        .hero .date {
            display: inline-block;
            margin-top: 16px;
            padding: 5px 12px;
            border-radius: 6px;
            background: #e1e8f8;
            font-size: .54rem;
            font-weight: 500;
            color: var(--navy);
        }

        /* Cards */
        .card {
            background: var(--card);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(47, 61, 94, .04), 0 6px 18px rgba(47, 61, 94, .04);
        }

        .stats {
            margin-top: 18px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .stat { padding: 18px 20px 16px; }

        .stat .head { display: flex; align-items: center; gap: 12px; }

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
        .stat .label { font-size: .64rem; font-weight: 500; color: var(--text); }
        .stat .num { margin-top: 12px; font-size: 1.7rem; font-weight: 700; color: var(--navy); line-height: 1; }
        .stat .info { margin-top: 12px; font-size: .56rem; color: var(--muted); }

        /* Panels */
        .panels {
            margin-top: 18px;
            display: grid;
            grid-template-columns: 1.75fr 1fr;
            gap: 16px;
        }

        .panel { padding: 20px 22px 22px; }
        .panel > h3 { font-size: .9rem; font-weight: 700; color: var(--navy); margin-bottom: 10px; }

        .story {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 0;
        }

        .story + .story { border-top: 1px solid #edf0f7; }

        .story .ico { color: var(--navy); }
        .story .ico svg { width: 14px; height: 14px; }
        .story .body { flex: 1; min-width: 0; }
        .story .judul { display: block; font-size: .68rem; font-weight: 600; color: var(--navy); }
        .story .meta { display: block; margin-top: 6px; font-size: .55rem; color: var(--muted); }

        .pill {
            flex: none;
            min-width: 80px;
            padding: 5px 14px;
            border-radius: 999px;
            text-align: center;
            font-size: .55rem;
            font-weight: 500;
        }

        .pill.menunggu   { background: #fbf0c8; color: #7c5d0b; border: 1px solid #f3e3a6; }
        .pill.ditolak    { background: #fbe3e3; color: #a63a3a; border: 1px solid #f4cdcd; }
        .pill.diproses   { background: #e1e8f8; color: var(--navy); border: 1px solid #d3ddf3; }
        .pill.ditanggapi { background: #e0f1e7; color: #25613f; border: 1px solid #c9e5d4; }

        .empty { padding: 18px 0; font-size: .66rem; color: var(--muted); }

        .next .chip {
            display: inline-block;
            margin-top: 4px;
            padding: 6px 14px;
            border-radius: 6px;
            background: #e5eaf6;
            font-size: .56rem;
            font-weight: 500;
            color: var(--navy);
        }

        .next .who { margin-top: 18px; font-size: 1.05rem; font-weight: 700; color: var(--navy); }
        .next .topic { margin-top: 8px; font-size: .6rem; color: var(--muted); }

        .next .room {
            margin-top: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: .62rem;
            color: var(--text);
        }

        .next .room svg { width: 13px; height: 13px; color: var(--navy); }
        .next .note { margin-top: 22px; font-size: .52rem; color: var(--muted); }

        /* Responsive */
        @media (max-width: 980px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { display: none; }
            .panels { grid-template-columns: 1fr; }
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

    
    <aside class="sidebar">
        <a href="<?php echo e($url('beranda')); ?>" class="brand">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.700 7.100L4 20.500l1.400-4.600A8 8 0 1 1 21 12z"/></svg>
            Dengar.id
        </a>

        <div class="nav-label">Ruang Konselor</div>

        <nav class="nav" aria-label="Menu konselor">
            <a href="<?php echo e($url('beranda')); ?>" class="<?php echo e($active === 'beranda' ? 'is-active' : ''); ?>" aria-current="<?php echo e($active === 'beranda' ? 'page' : 'false'); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                Beranda
            </a>
            <a href="<?php echo e($url('kotakMasuk')); ?>" class="<?php echo e($active === 'kotakMasuk' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.500 3.500a2.100 2.100 0 0 1 3 3L7 19l-4 1 1-4L16.500 3.500z"/></svg>
                Kotak Masuk Cerita
            </a>
            <a href="<?php echo e($url('jadwal')); ?>" class="<?php echo e($active === 'jadwal' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>
                Jadwal Konseling
            </a>
            <a href="<?php echo e($url('profil')); ?>" class="<?php echo e($active === 'profil' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                Profil Akun
            </a>
        </nav>

        <div class="safe-card">
            <div class="ico">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.500-3.300 8-8 9-4.700-1-8-4.500-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
            </div>
            <strong>Jaga kepercayaan siswa</strong>
            <p>Identitas hanya terlihat setelah siswa memberikan persetujuan.</p>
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
            <span class="title">Ruang konseling • Konselor</span>

            <a href="<?php echo e($url('profil')); ?>" class="profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                <span>
                    <strong><?php echo e($nama); ?></strong>
                    <small><?php echo e($jabatan); ?></small>
                </span>
            </a>
        </header>

        <main class="content">
            <h1 class="page-title">Beranda</h1>
            <p class="page-sub">Dampingi setiap cerita dengan empati dan perhatian.</p>

            
            <section class="hero">
                <h2><?php echo e($salam); ?>, <?php echo e($sapaan); ?>.</h2>
                <p>Ada cerita yang menunggu untuk didengarkan. Mari hadir dengan empati.</p>
                <span class="date"><?php echo e($tanggal); ?></span>
            </section>

            
            <section class="stats" aria-label="Ringkasan">
                <article class="card stat">
                    <div class="head">
                        <span class="ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.700 7.100L4 20.500l1.400-4.600A8 8 0 1 1 21 12z"/></svg>
                        </span>
                        <span class="label">Cerita masuk</span>
                    </div>
                    <div class="num"><?php echo e($ceritaMasuk); ?></div>
                    <div class="info"><?php echo e($ceritaMasukInfo); ?></div>
                </article>

                <article class="card stat">
                    <div class="head">
                        <span class="ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.500-3.300 8-8 9-4.700-1-8-4.500-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
                        </span>
                        <span class="label">Permintaan tindak lanjut</span>
                    </div>
                    <div class="num"><?php echo e($tindakLanjut); ?></div>
                    <div class="info"><?php echo e($tindakLanjutInfo); ?></div>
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
            </section>

            
            <section class="panels">

                <article class="card panel">
                    <h3>Cerita yang perlu perhatian</h3>

                    <?php $__empty_1 = true; $__currentLoopData = $ceritaPerhatian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e($url('cerita', $c['id'])); ?>" class="story">
                            <span class="ico">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.700 7.100L4 20.500l1.400-4.600A8 8 0 1 1 21 12z"/></svg>
                            </span>
                            <span class="body">
                                <span class="judul"><?php echo e($c['judul']); ?></span>
                                <span class="meta">Anonim #<?php echo e($c['kode']); ?> • <?php echo e($c['kategori']); ?></span>
                            </span>
                            <span class="pill <?php echo e($c['status']); ?>"><?php echo e($statusLabel[$c['status']] ?? ucfirst($c['status'])); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="empty">Belum ada cerita yang perlu perhatian.</p>
                    <?php endif; ?>
                </article>

                <article class="card panel next">
                    <h3>Jadwal terdekat</h3>

                    <?php if($jadwalTerdekat): ?>
                        <a href="<?php echo e($url('jadwalShow', $jadwalTerdekat['id'])); ?>">
                            <span class="chip"><?php echo e($jadwalTerdekat['tanggal']); ?></span>
                            <div class="who"><?php echo e($jadwalTerdekat['siswa']); ?></div>
                            <div class="topic"><?php echo e($jadwalTerdekat['topik']); ?></div>
                            <div class="room">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                                <?php echo e($jadwalTerdekat['ruang']); ?>

                            </div>
                        </a>
                        <p class="note"><?php echo e($jadwalTerdekat['catatan']); ?></p>
                    <?php else: ?>
                        <p class="empty">Belum ada jadwal konseling.</p>
                    <?php endif; ?>
                </article>

            </section>
        </main>
    </div>
</div>
</body>
</html>

<?php /**PATH C:\dengar-id\resources\views/counselor/dashboard.blade.php ENDPATH**/ ?>