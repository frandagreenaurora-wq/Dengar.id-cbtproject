<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Kotak Masuk Cerita — Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    
    <?php
        $routeNames = [
            'beranda'    => 'counselor.dashboard',      // beranda konselor
            'kotakMasuk' => 'counselor.stories.index',  // halaman ini (GET)
            'jadwal'     => 'counselor.schedules.index',// jadwal konseling
            'profil'     => 'counselor.profile',      // profil akun (belum ada halaman terpisah)
            'detail'     => 'counselor.stories.show',   // tombol "Lihat Detail" (GET, param id)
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
        $active  = $active ?? 'kotakMasuk';
        $nama    = $nama ?? (auth()->user()->name ?? 'Rina Wulandari');
        $jabatan = $jabatan ?? 'Guru BK';

        /*
         * Struktur tiap cerita:
         *  id, kategori, kode (mis. C-023), tanggal, judul, isi (ringkasan),
         *  status ('menunggu' | 'ditolak' | 'disetujui')
         */
        $cerita = $cerita ?? [
            [
                'id' => 23, 'kategori' => 'PKL', 'kode' => 'C-023', 'tanggal' => '17 November 2024',
                'judul' => 'Cemas menjelang persiapan PKL',
                'isi' => 'Saya khawatir tidak bisa mengikuti ritme kerja saat PKL. Saya ingin belajar mengelola rasa cemas ini.',
                'status' => 'menunggu',
            ],
            [
                'id' => 22, 'kategori' => 'Akademik', 'kode' => 'C-022', 'tanggal' => '14 November 2024',
                'judul' => 'Sulit fokus saat belajar',
                'isi' => 'Akhir-akhir ini saya sulit berkonsentrasi di kelas. Tugas terasa menumpuk dan saya bingung harus mulai dari mana.',
                'status' => 'ditolak',
            ],
            [
                'id' => 21, 'kategori' => 'Pertemanan', 'kode' => 'C-021', 'tanggal' => '10 November 2024',
                'judul' => 'Mengelola rasa cemas',
                'isi' => 'Saya ingin lebih tenang saat menyampaikan pendapat kepada teman. Saya sudah siap mengikuti pendampingan.',
                'status' => 'disetujui',
            ],
        ];

        $statusLabel = [
            'menunggu'  => 'Menunggu',
            'ditolak'   => 'Ditolak',
            'disetujui' => 'Disetujui',
        ];

        $infoBanner = $infoBanner ?? 'Cerita anonim secara bawaan. Identitas siswa hanya terbuka setelah permintaan disetujui.';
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

        /* Banner */
        .banner {
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #e6ecfb;
            border: 1px solid #dbe3f6;
            font-size: .6rem;
            color: var(--navy);
        }

        .banner svg { width: 13px; height: 13px; }

        /* Story cards */
        .list { margin-top: 16px; display: flex; flex-direction: column; gap: 16px; }

        .story {
            padding: 16px 20px 16px;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 1px 2px rgba(47, 61, 94, .04), 0 6px 18px rgba(47, 61, 94, .05);
        }

        .story-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .story-meta { display: flex; align-items: center; gap: 14px; min-width: 0; }

        .tag {
            min-width: 82px;
            padding: 5px 14px;
            border-radius: 999px;
            background: #e5eaf8;
            text-align: center;
            font-size: .55rem;
            font-weight: 500;
            color: var(--navy);
        }

        .code { font-size: .55rem; color: var(--muted); }

        .pill {
            flex: none;
            min-width: 70px;
            padding: 5px 14px;
            border-radius: 999px;
            text-align: center;
            font-size: .55rem;
            font-weight: 500;
        }

        .pill.menunggu  { background: #fbf0c8; color: #7c5d0b; border: 1px solid #f3e3a6; }
        .pill.ditolak   { background: #fbe3e3; color: #a63a3a; border: 1px solid #f4cdcd; }
        .pill.disetujui { background: #dff2e6; color: #25613f; border: 1px solid #c6e4d1; }

        .story h3 { margin-top: 14px; font-size: .95rem; font-weight: 700; color: var(--navy); }

        .excerpt {
            margin-top: 10px;
            max-width: 90%;
            font-size: .6rem;
            line-height: 1.6;
            color: var(--text);
        }

        .story-foot { margin-top: 6px; display: flex; justify-content: flex-end; }

        .btn-light {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 26px;
            border-radius: 8px;
            background: #fff;
            border: 1px solid #d6ddec;
            font-size: .62rem;
            font-weight: 600;
            color: var(--navy);
            transition: background .15s ease;
        }

        .btn-light:hover { background: #f5f7fc; }
        .btn-light:focus-visible { outline: 2px solid #8fa3d6; outline-offset: 3px; }

        .empty {
            padding: 40px 20px;
            border-radius: 14px;
            background: #fff;
            text-align: center;
            font-size: .7rem;
            color: var(--muted);
        }

        .pager { margin-top: 20px; font-size: .64rem; }

        /* Responsive */
        @media (max-width: 980px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { display: none; }
        }

        @media (max-width: 640px) {
            .topbar .title { display: none; }
            .topbar { justify-content: flex-end; }
            .content { padding: 20px 16px 32px; }
            .story { padding: 16px; }
            .story-meta { flex-wrap: wrap; gap: 8px; }
            .excerpt { max-width: 100%; }
            .story-foot { justify-content: stretch; }
            .story-foot .btn-light { width: 100%; }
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
            <a href="<?php echo e($url('beranda')); ?>" class="<?php echo e($active === 'beranda' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                Beranda
            </a>
            <a href="<?php echo e($url('kotakMasuk')); ?>" class="<?php echo e($active === 'kotakMasuk' ? 'is-active' : ''); ?>" aria-current="<?php echo e($active === 'kotakMasuk' ? 'page' : 'false'); ?>">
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
            <h1 class="page-title">Kotak Masuk Cerita</h1>
            <p class="page-sub">Dengarkan ceritanya. Hormati pilihan dan privasinya.</p>

            <div class="banner" role="note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.500-3.300 8-8 9-4.700-1-8-4.500-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
                <?php echo e($infoBanner); ?>

            </div>

            <section class="list" aria-label="Daftar cerita masuk">
                <?php $__empty_1 = true; $__currentLoopData = $cerita; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="story">
                        <div class="story-top">
                            <div class="story-meta">
                                <span class="tag"><?php echo e($c['kategori']); ?></span>
                                <span class="code">
                                    <?php if(!empty($c['siswa'])): ?>
                                        <?php echo e($c['siswa']); ?>

                                    <?php else: ?>
                                        Anonim #<?php echo e($c['kode']); ?>

                                    <?php endif; ?>
                                    • <?php echo e($c['tanggal']); ?>

                                </span>
                            </div>
                            <span class="pill <?php echo e($c['status']); ?>"><?php echo e($statusLabel[$c['status']] ?? ucfirst($c['status'])); ?></span>
                        </div>

                        <h3><?php echo e($c['judul']); ?></h3>
                        <p class="excerpt"><?php echo e($c['isi']); ?></p>

                        <div class="story-foot">
                            <a href="<?php echo e($url('detail', $c['id'])); ?>" class="btn-light">Lihat Detail</a>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty">Belum ada cerita masuk.</div>
                <?php endif; ?>
            </section>

            
            <?php if(is_object($cerita) && method_exists($cerita, 'hasPages') && $cerita->hasPages()): ?>
                <div class="pager"><?php echo e($cerita->links()); ?></div>
            <?php endif; ?>
        </main>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\dengar-id\resources\views\counselor\stories\index.blade.php ENDPATH**/ ?>