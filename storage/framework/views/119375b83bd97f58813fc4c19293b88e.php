<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'dengar.id'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="/css/student-dashboard.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --purple:#621DEB; --lime:#B6EB0A; --navy:#16324A; --muted:#5F6E7C; --border:#D9E0EE; --card:#FDFEF8; --danger:#FF5B5B; }
        * { box-sizing:border-box; margin:0; padding:0; }
        body {
            font-family:'Poppins',sans-serif; min-height:100vh; color:var(--navy);
            background:var(--purple) url('<?php echo e(asset('images/bg-login.png')); ?>') center / cover fixed no-repeat;
        }

        /* Bar atas: logo kiri, akun + logout kanan (hanya saat login) */
        .topbar { position:absolute; top:0; left:0; right:0; display:flex; align-items:center; justify-content:space-between; padding:23px; color:#fff; z-index:1; }
        .brand { display:flex; align-items:center; gap:9px; }
        .brand-icon { width:38px; height:38px; border-radius:10px; background:#fff; display:grid; place-items:center; }
        .brand-name { font-size:20px; font-weight:700; line-height:1; letter-spacing:-.3px; }
        .brand-name span { color:var(--lime); }
        .brand-sub { font-size:10px; letter-spacing:1.2px; text-transform:uppercase; margin-top:4px; opacity:.9; }
        .account { display:flex; align-items:center; gap:14px; font-size:13px; text-align:right; }
        .account small { display:block; font-size:11px; opacity:.8; }
        .logout { height:40px; padding:0 18px; border:0; border-radius:10px; cursor:pointer; background:var(--lime); color:#fff; font:600 13px 'Poppins',sans-serif; }
        .logout:hover { filter:brightness(.95); }
        .logout:focus-visible { outline:2px solid #fff; outline-offset:2px; }

        /* Teks umum */
        h1 { font-size:32px; font-weight:600; letter-spacing:-.5px; line-height:1.2; }
        .subtitle { font-size:13px; color:var(--muted); margin-top:12px; }

        /* Dashboard */
        .wrap { max-width:960px; margin:96px auto 48px; padding:0 24px; }
        .card { background:var(--card); border-radius:40px; padding:56px 53px 48px; }
        .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; margin-top:36px; }
        .stat { background:#fff; border:1px solid var(--border); border-radius:16px; padding:20px; }
        .stat b { display:block; font-size:32px; font-weight:600; line-height:1.1; }
        .stat span { display:block; font-size:12px; color:var(--muted); margin-top:6px; }
        .stat.accent { background:var(--lime); border-color:var(--lime); }
        .stat.accent span { color:var(--navy); }

        @media (max-width:560px) {
            .card { padding:40px 24px 32px; border-radius:32px; }
            h1 { font-size:26px; }
            .account div { display:none; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <?php if (! (request()->routeIs('login'))): ?>
    <header class="topbar">
        <div class="brand">
            <div class="brand-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#16324A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12a8 8 0 1 1 3.2 6.4L3.5 20l1.2-3.9A8 8 0 0 1 4 12z"/></svg>
            </div>
            <div>
                <div class="brand-name">dengar<span>.id</span></div>
                <div class="brand-sub">Student Portal</div>
            </div>
        </div>

        <?php if(auth()->guard()->check()): ?>
            <div class="account">
                <?php if(auth()->user()->role === 'user'): ?>
                    <a href="<?php echo e(route('student.profile')); ?>" style="color:#fff; font-size:13px; text-decoration:none; margin-right:8px;">Profil</a>
                <?php endif; ?>
                <div><?php echo e(auth()->user()->username); ?><small><?php echo e(['user' => 'Siswa', 'counselor' => 'Konselor', 'admin' => 'Admin'][auth()->user()->role] ?? ''); ?></small></div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="logout" type="submit">Logout</button>
                </form>
            </div>
        <?php endif; ?>
    </header>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\dengar-id\resources\views\layouts\app.blade.php ENDPATH**/ ?>