
<?php
    // ---- 1. NAMA ROUTE (sesuaikan dengan route-mu) ----
    $routes = [
        'beranda'       => 'user.dashboard',
        'tulis_cerita'  => 'student.stories.create',
        'notifikasi'    => 'student.notifications.index',
        'profil'        => 'student.profile',
        'ubah_password' => 'student.profile.password',
        'logout'        => 'logout',          // route POST
    ];
    $url = fn ($key) => \Illuminate\Support\Facades\Route::has($routes[$key]) ? route($routes[$key]) : '#';
    $aktif = fn ($key) => request()->routeIs($routes[$key]);

    // ---- 2. DATA (fallback ke data contoh) ----
    $user = auth()->user();
    $siswa = $siswa ?? [
        'nama'    => $user->name ?? 'Nadia Putri',
        'sekolah' => 'SMK Wikrama Bogor',
        'nis'     => '12309876',
        'kelas'   => 'PPLG XI-2',
        'rayon'   => 'Cicurug 3',
        'email'   => $user->email ?? 'nadia@smkwikrama.sch.id',
        'status'  => 'Siswa aktif',
    ];
    $cerita = $cerita ?? 'Mengelola rasa cemas';
    $perjalanan = $perjalanan ?? [
        [
            'tanggal'   => '18 November 2024',
            'judul'     => 'Lebih siap menghadapi tantangan',
            'deskripsi' => 'Mulai menerapkan latihan napas dan menyusun target kecil harian.',
            'status'    => 'Berkembang',
            'selesai'   => true,
        ],
        [
            'tanggal'   => '11 November 2024',
            'judul'     => 'Langkah pertama untuk bercerita',
            'deskripsi' => 'Mengenali pemicu kecemasan dan menyepakati rencana pendampingan.',
            'status'    => 'Sesi awal',
            'selesai'   => false,
        ],
    ];
    $jadwal = $jadwal ?? [
        'tanggal'    => 'Kamis, 21 November 2024',
        'waktu'      => '10.00–10.30 WIB',
        'ruang'      => 'Ruang BK',
        'pendamping' => 'Ibu Rina',
    ];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Profil &amp; Perkembangan — Dengar.id</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #eef2fa;
            --surface: #ffffff;
            --ink: #3a4663;
            --ink-soft: #6b7794;
            --ink-faint: #8a93a8;
            --line: #e3e8f3;
            --navy: #2f3d5e;
            --blue-soft: #e8eefb;
            --blue-chip: #e3e9f6;
            --active-bg: #eaf0fb;
            --radius: 16px;
            --sidebar-w: 224px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: var(--surface);
            color: var(--ink);
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        svg { display: block; flex-shrink: 0; }
        :focus-visible { outline: 2px solid var(--navy); outline-offset: 2px; }

        /* ---------- Sidebar (konsisten dashboard) ---------- */
        .sidebar {
            width: 224px; background: #fff; border-right: 1px solid var(--border, #e3e8f3);
            padding: 22px 18px 20px; display: flex; flex-direction: column;
            position: sticky; top: 0; height: 100vh; flex-shrink: 0;
        }
        .brand {
            display: flex; align-items: center; gap: 9px; padding: 0 4px;
            font-weight: 700; font-size: 1.02rem; color: var(--navy, #2f3d5e);
            text-decoration: none;
        }
        .brand svg { width: 18px; height: 18px; }
        .nav-label {
            margin: 28px 4px 10px; font-size: .58rem; font-weight: 600;
            letter-spacing: .04em; text-transform: uppercase; color: var(--muted, #6b7794);
        }
        .nav { display: flex; flex-direction: column; gap: 4px; }
        .nav a {
            display: flex; align-items: center; gap: 12px; padding: 11px 12px;
            border-radius: 10px; font-size: .72rem; font-weight: 500;
            color: var(--text, #3a4663); transition: background .15s ease;
        }
        .nav a svg { width: 15px; height: 15px; }
        .nav a:hover { background: #f3f6fc; }
        .nav a.is-active { background: var(--active, #dfe7fa); color: var(--navy, #2f3d5e); font-weight: 600; }
        .safe-card {
            margin-top: auto; padding: 16px 14px; border-radius: 12px;
            background: var(--soft, #e9eefb);
        }
        .safe-card .ico {
            width: 26px; height: 26px; margin-bottom: 10px; display: grid; place-items: center;
            border-radius: 50%; background: #d8e1f8; color: var(--navy, #2f3d5e);
        }
        .safe-card .ico svg { width: 13px; height: 13px; }
        .safe-card strong { display: block; font-size: .7rem; color: var(--navy, #2f3d5e); }
        .safe-card p { margin-top: 5px; font-size: .58rem; line-height: 1.6; color: var(--muted, #6b7794); }
        .logout-form { margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border, #e3e8f3); }
        .logout-btn {
            width: 100%; display: flex; align-items: center; gap: 12px; padding: 10px 12px;
            border: 0; border-radius: 10px; background: transparent;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            font-size: .72rem; font-weight: 500; color: var(--text, #3a4663); cursor: pointer;
        }
        .logout-btn svg { width: 15px; height: 15px; }
        .logout-btn:hover { background: #f3f6fc; }

        /* ---------- Layout ---------- */
        .app { display: flex; min-height: 100vh; }

        /* ---------- Sidebar ---------- */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--line);
            padding: 22px 18px 20px;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            flex-shrink: 0;
        }
        .brand { display: flex; align-items: center; gap: 9px; padding: 0 4px; font-size: 1.02rem; font-weight: 700; }
        .menu-label { margin: 36px 8px 12px; font-size: 10px; letter-spacing: .06em; text-transform: uppercase; color: var(--ink-soft); font-weight: 500; }
        .menu { display: flex; flex-direction: column; gap: 6px; }
        .menu a {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 14px; border-radius: 12px;
            font-size: 13px; color: var(--ink-soft); font-weight: 500;
            border: 1px solid transparent;
        }
        .menu a:hover { background: #f6f8fc; }
        .menu a.active { background: var(--active-bg); color: var(--ink); border-color: #dfe7f6; }

        .safe-card {
            margin-top: auto; background: var(--active-bg);
            border-radius: 14px; padding: 16px 16px 18px;
        }
        .safe-card svg { margin-bottom: 12px; color: var(--ink-soft); }
        .safe-card strong { display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; }
        .safe-card p { font-size: 10.5px; line-height: 1.55; color: var(--ink-soft); }

        .logout {
            margin-top: 34px; padding: 4px 8px;
            display: flex; align-items: center; gap: 12px;
            font-size: 13px; font-weight: 500; color: var(--ink);
            background: none; border: 0; cursor: pointer; font-family: inherit; width: 100%; text-align: left;
        }

        /* ---------- Main ---------- */
        .main { flex: 1; min-width: 0; display: flex; flex-direction: column; background: var(--bg); }
        .topbar {
            height: 62px; background: var(--surface);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px 0 24px; border-bottom: 1px solid var(--line);
        }
        .topbar .title { font-size: 12.5px; color: var(--ink); font-weight: 500; }
        .topbar-right { display: flex; align-items: center; gap: 22px; }
        .bell { display: grid; place-items: center; width: 36px; height: 36px; color: var(--ink-soft); border-radius: 50%; }
        .bell:hover { background: #f3f5fa; }
        .user-chip {
            display: flex; align-items: center; gap: 10px;
            border: 1px solid var(--line); border-radius: 12px;
            padding: 8px 40px 8px 12px; background: var(--surface);
            min-width: 200px;
        }
        .user-chip .ava { color: var(--ink-soft); }
        .user-chip b { display: block; font-size: 11.5px; font-weight: 600; line-height: 1.3; }
        .user-chip span { display: block; font-size: 9.5px; color: var(--ink-soft); }

        .content { padding: 34px 34px 40px; max-width: 1000px; width: 100%; }
        .page-title { font-size: 28px; font-weight: 600; letter-spacing: -.02em; }
        .page-sub { margin-top: 10px; font-size: 13px; color: var(--ink-soft); }

        .card { background: var(--surface); border-radius: var(--radius); border: 1px solid var(--line); }

        /* ---------- Profil ---------- */
        .profile { margin-top: 24px; padding: 20px 24px 22px; }
        .profile-top { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .profile-id { display: flex; align-items: center; gap: 18px; }
        .avatar {
            width: 56px; height: 56px; border-radius: 14px; background: var(--blue-soft);
            display: grid; place-items: center; color: var(--ink-soft);
        }
        .profile-id h2 { font-size: 20px; font-weight: 600; letter-spacing: -.01em; }
        .profile-id p { margin-top: 6px; font-size: 11.5px; color: var(--ink-soft); }
        .chip {
            display: inline-flex; align-items: center; padding: 6px 14px; border-radius: 999px;
            background: var(--blue-chip); font-size: 10.5px; font-weight: 500; color: var(--ink);
        }
        .profile-top .chip { align-self: flex-start; min-width: 134px; justify-content: flex-start; padding: 6px 12px; border-radius: 8px; }
        .facts { display: grid; grid-template-columns: 1.05fr 1fr 1fr 1.4fr; gap: 16px; margin-top: 26px; }
        .fact dt { font-size: 8.5px; letter-spacing: .08em; text-transform: uppercase; color: var(--ink-soft); font-weight: 500; }
        .fact dd { margin-top: 7px; font-size: 11.5px; font-weight: 500; }

        .btn-password {
            margin-top: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            padding: 9px 16px; border-radius: 10px; border: 1px solid var(--line);
            background: var(--navy); color: #fff; font-size: 12px; font-weight: 600;
            cursor: pointer; font-family: inherit;
        }
        .btn-password:hover { background: #26324f; }

        /* ---------- Modal ubah password ---------- */
        .modal-backdrop {
            position: fixed; inset: 0; background: rgba(31,42,68,.45);
            display: none; align-items: center; justify-content: center; z-index: 50;
            padding: 16px;
        }
        .modal-backdrop.is-open { display: flex; }
        .modal {
            background: var(--surface); border-radius: 16px; border: 1px solid var(--line);
            width: 100%; max-width: 420px; padding: 24px 26px 22px;
            box-shadow: 0 10px 40px rgba(31,42,68,.18);
        }
        .modal h3 { font-size: 16px; font-weight: 600; margin-bottom: 6px; }
        .modal p { font-size: 12px; color: var(--ink-soft); margin-bottom: 16px; }
        .modal .field { margin-bottom: 14px; }
        .modal .field label { display: block; font-size: 11px; font-weight: 500; margin-bottom: 6px; color: var(--ink); }
        .modal .field input {
            width: 100%; height: 38px; padding: 0 12px; border-radius: 10px;
            border: 1px solid var(--line); font-family: inherit; font-size: 13px;
        }
        .modal .field input:focus { outline: 2px solid var(--navy); outline-offset: 1px; }
        .modal .err { margin-top: 6px; font-size: 11px; color: #d6453f; }
        .modal .ok { margin-bottom: 12px; padding: 10px 12px; border-radius: 10px; background: #e4f3ea; color: #25613f; font-size: 12px; }
        .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }
        .modal-actions button {
            padding: 9px 16px; border-radius: 10px; font-size: 12px; font-weight: 600;
            cursor: pointer; font-family: inherit; border: 1px solid var(--line);
        }
        .modal-actions .btn-cancel { background: #fff; color: var(--ink); }
        .modal-actions .btn-save { background: var(--navy); color: #fff; border-color: var(--navy); }

        /* ---------- Bawah ---------- */
        .grid { display: grid; grid-template-columns: minmax(0, 1.9fr) minmax(0, 1fr); gap: 20px; margin-top: 20px; align-items: start; }
        .journey { padding: 24px 28px 30px; }
        .journey h3 { font-size: 15px; font-weight: 600; }
        .journey .cerita { margin-top: 8px; font-size: 11.5px; color: var(--ink-soft); }

        .timeline { margin-top: 24px; list-style: none; position: relative; }
        .t-item { position: relative; display: grid; grid-template-columns: 24px 1fr; column-gap: 16px; padding-bottom: 28px; }
        .t-item:last-child { padding-bottom: 0; }
        .t-item::before { /* garis penghubung */
            content: ''; position: absolute; left: 11px; top: 26px; bottom: 2px; width: 2px; background: var(--line);
        }
        .t-item:last-child::before { display: none; }
        .dot { width: 24px; height: 24px; border-radius: 50%; display: grid; place-items: center; z-index: 1; }
        .dot.done { background: var(--navy); color: #fff; }
        .dot.early { background: var(--blue-chip); color: var(--navy); }
        .t-date { font-size: 8.5px; letter-spacing: .05em; text-transform: uppercase; color: var(--ink-soft); font-weight: 500; padding-top: 2px; }
        .t-title { margin-top: 10px; font-size: 13.5px; font-weight: 600; }
        .t-desc { margin-top: 8px; font-size: 11.5px; line-height: 1.55; color: var(--ink-soft); }
        .t-item .chip { margin-top: 14px; font-size: 10px; padding: 5px 12px; border-radius: 8px; }

        .next { background: var(--blue-soft); border-color: #dde6f7; padding: 24px 24px 28px; }
        .next .ico { color: var(--ink-soft); }
        .next h3 { margin-top: 26px; font-size: 15px; font-weight: 600; }
        .next .tgl { margin-top: 14px; font-size: 13px; font-weight: 600; }
        .next .wkt { margin-top: 8px; font-size: 11px; color: var(--ink-soft); }
        .next .pend { margin-top: 38px; font-size: 10.5px; color: var(--ink-soft); }

        /* ---------- Responsif ---------- */
        @media (max-width: 980px) {
            .grid { grid-template-columns: 1fr; }
            .facts { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 760px) {
            :root { --sidebar-w: 72px; }
            .sidebar { padding: 18px 10px; align-items: center; }
            .brand span, .menu-label, .menu a span, .safe-card, .logout span { display: none; }
            .brand { padding: 0; }
            .menu a { padding: 12px; }
            .user-chip { min-width: 0; padding-right: 14px; }
            .content { padding: 24px 16px 32px; }
        }
        @media (max-width: 520px) {
            .topbar .title { display: none; }
            .profile-top { flex-direction: column; align-items: flex-start; }
            .facts { grid-template-columns: 1fr; }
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
            <a href="<?php echo e($url('beranda')); ?>" class="<?php echo e($aktif('beranda') ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                Beranda
            </a>
            <a href="<?php echo e($url('tulis_cerita')); ?>" class="<?php echo e($aktif('tulis_cerita') ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.500 3.500a2.100 2.100 0 0 1 3 3L7 19l-4 1 1-4L16.500 3.500z"/></svg>
                Tulis Cerita
            </a>
            <a href="<?php echo e($url('notifikasi')); ?>" class="<?php echo e($aktif('notifikasi') ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.700 21a2 2 0 0 1-3.400 0"/></svg>
                Notifikasi
            </a>
            <a href="<?php echo e($url('profil')); ?>" class="is-active" aria-current="page">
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
            <div class="title">Ruang konseling siswa</div>
            <div class="topbar-right">
                <a href="<?php echo e($url('notifikasi')); ?>" class="bell" aria-label="Notifikasi">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/></svg>
                </a>
                <div class="user-chip">
                    <svg class="ava" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                    <div>
                        <b><?php echo e($siswa['nama']); ?></b>
                        <span>Siswa • <?php echo e($siswa['kelas']); ?></span>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            <h1 class="page-title">Profil &amp; Perkembangan</h1>
            <p class="page-sub">Setiap langkah kecil adalah sebuah kemajuan.</p>

            
            <section class="card profile" aria-label="Profil siswa">
                <div class="profile-top">
                    <div class="profile-id">
                        <div class="avatar">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                        </div>
                        <div>
                            <h2><?php echo e($siswa['nama']); ?></h2>
                            <p>Siswa <?php echo e($siswa['sekolah']); ?></p>
                        </div>
                    </div>

                </div>
                <button type="button" class="btn-password" id="btnUbahPassword">Ubah Password</button>

                <dl class="facts">
                    <div class="fact"><dt>NIS</dt><dd><?php echo e($siswa['nis']); ?></dd></div>
                    <div class="fact"><dt>Kelas</dt><dd><?php echo e($siswa['kelas']); ?></dd></div>
                    <div class="fact"><dt>Rayon</dt><dd><?php echo e($siswa['rayon']); ?></dd></div>
                    <div class="fact"><dt>Email</dt><dd><?php echo e($siswa['email']); ?></dd></div>
                </dl>
            </section>

            <div class="grid">
                
                <section class="card journey" aria-label="Perjalanan konseling">
                    <h3>Perjalanan konselingmu</h3>
                    <p class="cerita">Cerita: <?php echo e($cerita); ?></p>

                    <ol class="timeline">
                        <?php $__currentLoopData = $perjalanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="t-item">
                                <span class="dot <?php echo e(!empty($item['selesai']) ? 'done' : 'early'); ?>">
                                    <?php if(!empty($item['selesai'])): ?>
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                                    <?php else: ?>
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                                    <?php endif; ?>
                                </span>
                                <div>
                                    <div class="t-date"><?php echo e($item['tanggal']); ?></div>
                                    <div class="t-title"><?php echo e($item['judul']); ?></div>
                                    <p class="t-desc"><?php echo e($item['deskripsi']); ?></p>
                                    <?php
                                        $statusKey = strtolower(str_replace([' ', '_'], '', (string) ($item['status'] ?? '')));
                                        $chipStyle = match ($statusKey) {
                                            'pemahamanawal', 'initialunderstanding' => 'background:#fbf0c8;color:#7c5d0b;border:1px solid #f3e3a6;',
                                            'membaik', 'improving' => 'background:#dff2e6;color:#25613f;border:1px solid #c6e4d1;',
                                            'memburuk', 'worsening' => 'background:#fbe3e3;color:#a63a3a;border:1px solid #f4cdcd;',
                                            default => '',
                                        };
                                    ?>
                                    <span class="chip" style="<?php echo e($chipStyle); ?>"><?php echo e($item['status']); ?></span>
                                </div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ol>
                </section>

                
                <aside class="card next" aria-label="Jadwal selanjutnya">
                    <svg class="ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16" rx="2.5"/><path d="M3 10h18"/><path d="M8 2.5v4"/><path d="M16 2.5v4"/></svg>
                    <h3>Jadwal selanjutnya</h3>
                    <div class="tgl"><?php echo e($jadwal['tanggal']); ?></div>
                    <div class="wkt"><?php echo e($jadwal['waktu']); ?> • <?php echo e($jadwal['ruang']); ?></div>
                    <div class="pend">Pendamping: <?php echo e($jadwal['pendamping']); ?></div>
                </aside>
            </div>
        </main>
    </div>
</div>
    
    <div class="modal-backdrop <?php echo e($errors->any() ? 'is-open' : ''); ?>" id="modalPassword">
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <h3 id="modalTitle">Ubah Password</h3>
            <p>Masukkan password lama dan password baru Anda.</p>

            <?php if(session('success')): ?>
                <div class="ok"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e($url('ubah_password')); ?>">
                <?php echo csrf_field(); ?>
                <div class="field">
                    <label for="current_password">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password" required>
                    <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password" required>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" id="btnBatalPassword">Batal</button>
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('btnUbahPassword');
            var modal = document.getElementById('modalPassword');
            var batal = document.getElementById('btnBatalPassword');
            if (btn && modal) {
                btn.addEventListener('click', function () { modal.classList.add('is-open'); });
            }
            if (batal && modal) {
                batal.addEventListener('click', function () { modal.classList.remove('is-open'); });
            }
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) modal.classList.remove('is-open');
                });
            }
        })();
    </script>
</body>
</html>
<?php /**PATH C:\dengar-id\resources\views/student/profile/index.blade.php ENDPATH**/ ?>