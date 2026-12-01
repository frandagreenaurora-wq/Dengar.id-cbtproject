<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Cerita Saya — Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php
        $routeNames = [
            'beranda'    => 'user.dashboard',
            'tulis'      => 'student.stories.create',
            'notifikasi' => 'student.notifications.index',
            'profil'     => 'student.profile',
            'logout'     => 'logout',
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        $active = $active ?? '';
        $nama   = $nama ?? (auth()->user()->student?->name ?? auth()->user()->name ?? auth()->user()->username ?? 'Siswa');
        $student = auth()->user()?->student;
        $kelas  = $kelas ?? ($student?->class_name
            ? trim($student->class_name.($student->rayon ? ' · '.$student->rayon : ''))
            : 'Siswa');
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
            --danger: #d6453f;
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

        .content { padding: 28px 28px 40px; max-width: 920px; width: 100%; }

        .page-title { font-size: 1.4rem; font-weight: 700; color: var(--navy); }
        .page-sub { margin-top: 6px; font-size: .7rem; color: var(--muted); }

        .alert-ok {
            margin-top: 16px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #e4f3ea;
            font-size: .64rem;
            color: #25613f;
        }

        .btn-dark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 36px;
            padding: 0 28px;
            border: 0;
            border-radius: 8px;
            background: var(--navy);
            color: #fff;
            font-family: var(--sans);
            font-size: .66rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s ease;
        }

        .btn-dark:hover { background: #26324f; }

        .story-card {
            padding: 22px 24px 20px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 1px 2px rgba(47, 61, 94, .04), 0 8px 22px rgba(47, 61, 94, .05);
            margin-bottom: 18px;
        }

        .story-card h3 { font-size: 18px; font-weight: 600; color: var(--navy); }

        .badge {
            padding: 6px 12px;
            border-radius: 999px;
            background: var(--navy);
            color: #fff;
            font-size: 12px;
            height: fit-content;
        }

        .badge.pending { background: #fbf0c8; color: #7c5d0b; border: 1px solid #f3e3a6; }
        .badge.ditanggapi { background: #dff2e6; color: #25613f; border: 1px solid #c6e4d1; }

        /* Responsive */
        @media (max-width: 980px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { display: none; }
        }

        @media (max-width: 640px) {
            .topbar .title { display: none; }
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

        <div class="nav-label">Ruang Siswa</div>

        <nav class="nav" aria-label="Menu siswa">
            <a href="<?php echo e($url('beranda')); ?>" class="<?php echo e($active === 'beranda' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                Beranda
            </a>
            <a href="<?php echo e($url('tulis')); ?>" class="<?php echo e($active === 'tulis' ? 'is-active' : ''); ?>" aria-current="<?php echo e($active === 'tulis' ? 'page' : 'false'); ?>">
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
            <h1 class="page-title">Cerita Saya</h1>
            <p class="page-sub">Lacak cerita yang sudah kamu kirim dan statusnya.</p>

            <?php if(session('success')): ?>
                <div class="alert-ok" role="status"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <div style="margin-top:24px;">
                <a href="<?php echo e($url('tulis')); ?>" class="btn-dark" style="display:inline-flex; width:auto; padding:0 20px;">Tulis Cerita</a>
            </div>

            <div style="margin-top:24px;">
                <?php $__empty_1 = true; $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="story-card">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <span style="width:34px; height:34px; display:grid; place-items:center; border-radius:10px; background:var(--soft); border:1px solid #dbe3f6; color:var(--navy); flex:none;" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px;"><path d="M21 12a8 8 0 0 1-11.700 7.100L4 20.500l1.400-4.600A8 8 0 1 1 21 12z"/></svg>
                            </span>
                            <div>
                                <h3 style="font-size:.9rem; font-weight:700; color:var(--navy);"><?php echo e($story->title); ?></h3>
                                <div style="margin-top:5px; font-size:.56rem; color:var(--muted);">Kategori: <?php echo e($story->category?->name ?? 'Tanpa kategori'); ?> · <?php echo e($story->created_at?->format('d M Y H:i')); ?></div>
                            </div>
                            <?php
                                $statusKey = strtolower((string) $story->status);
                                $badgeStyle = match ($statusKey) {
                                    'pending' => 'background:#fbf0c8;color:#7c5d0b;border:1px solid #f3e3a6;',
                                    'ditanggapi' => 'background:#dff2e6;color:#25613f;border:1px solid #c6e4d1;',
                                    default => 'background:#e5eaf6;color:var(--navy);',
                                };
                            ?>
                            <span style="margin-left:auto; min-width:88px; padding:5px 14px; border-radius:999px; text-align:center; font-size:.55rem; font-weight:500; <?php echo e($badgeStyle); ?>"><?php echo e(ucfirst($story->status)); ?></span>
                        </div>

                        <p style="margin-top:14px; max-width:52ch; font-size:.64rem; line-height:1.7; color:var(--text);"><?php echo e($story->content); ?></p>

                        <div style="margin-top:18px; display:flex; align-items:center; justify-content:space-between; gap:12px;">
                            <span class="status" style="padding:6px 12px; border-radius:6px; background:#e5eaf6; font-size:.55rem; font-weight:500; color:var(--navy);">Dikirim</span>
                            <a href="<?php echo e(route('student.stories.show', $story)); ?>" style="display:inline-flex; align-items:center; justify-content:center; height:36px; padding:0 26px; border-radius:8px; border:1px solid #d6ddec; background:#fff; color:var(--navy); font-size:.64rem; font-weight:600; text-decoration:none; box-sizing:border-box;">Lihat detail</a>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p style="margin-top:24px; color:var(--muted);">Kamu belum mengirim cerita.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>
</body>
</html><?php /**PATH C:\dengar-id\resources\views\student\stories\index.blade.php ENDPATH**/ ?>