<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Profil Akun �?" Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php
        $routeNames = [
            'beranda'       => 'counselor.dashboard',
            'kotakMasuk'    => 'counselor.stories.index',
            'jadwal'        => 'counselor.schedules.index',
            'profil'        => 'counselor.profile',
            'ubah_password' => 'counselor.profile.password',
            'logout'        => 'logout',
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        $active = 'profil';
        $nama = $nama ?? (auth()->user()->name ?? 'Konselor');
        $jabatan = $jabatan ?? 'Guru BK';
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

        .content { padding: 28px 28px 40px; max-width: 920px; width: 100%; }

        .page-title { font-size: 1.4rem; font-weight: 700; color: var(--navy); }
        .page-sub { margin-top: 6px; font-size: .7rem; color: var(--muted); }

        .card {
            margin-top: 22px;
            padding: 24px 26px 26px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 1px 2px rgba(47, 61, 94, .04), 0 8px 22px rgba(47, 61, 94, .04);
        }

        .card h2 { font-size: .95rem; font-weight: 700; color: var(--navy); margin-bottom: 14px; }

        .facts { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .fact dt { font-size: .6rem; letter-spacing: .06em; text-transform: uppercase; color: var(--muted); font-weight: 600; }
        .fact dd { margin-top: 6px; font-size: .85rem; font-weight: 500; color: var(--text); }

        .btn-password {
            margin-top: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--navy);
            color: #fff;
            font-size: .7rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-password:hover { background: #26324f; }

        /* Modal */
        .modal-backdrop {
            position: fixed; inset: 0; background: rgba(31,42,68,.45);
            display: none; align-items: center; justify-content: center; z-index: 50;
            padding: 16px;
        }

        .modal-backdrop.is-open { display: flex; }

        .modal {
            background: #fff;
            border-radius: 16px;
            border: 1px solid var(--border);
            width: 100%;
            max-width: 420px;
            padding: 24px 26px 22px;
            box-shadow: 0 10px 40px rgba(31,42,68,.18);
        }

        .modal h3 { font-size: 1rem; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
        .modal p { font-size: .7rem; color: var(--muted); margin-bottom: 16px; }

        .modal .field { margin-bottom: 14px; }
        .modal .field label { display: block; font-size: .7rem; font-weight: 600; margin-bottom: 6px; color: var(--text); }
        .modal .field input {
            width: 100%;
            height: 38px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            font-family: inherit;
            font-size: .8rem;
        }

        .modal .field input:focus { outline: 2px solid var(--navy); outline-offset: 1px; }
        .modal .err { margin-top: 6px; font-size: .7rem; color: #d6453f; }
        .modal .ok { margin-bottom: 12px; padding: 10px 12px; border-radius: 10px; background: #e4f3ea; color: #25613f; font-size: .75rem; }

        .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }
        .modal-actions button {
            padding: 9px 16px;
            border-radius: 10px;
            font-size: .75rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            border: 1px solid var(--border);
        }

        .modal-actions .btn-cancel { background: #fff; color: var(--text); }
        .modal-actions .btn-save { background: var(--navy); color: #fff; border-color: var(--navy); }

        @media (max-width: 980px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { display: none; }
        }

        @media (max-width: 640px) {
            .topbar .title { display: none; }
            .topbar { justify-content: flex-end; }
            .content { padding: 20px 16px 32px; }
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

        <div class="nav-label">Ruang Konselor</div>

        <nav class="nav" aria-label="Menu konselor">
            <a href="<?php echo e($url('beranda')); ?>" class="">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                Beranda
            </a>
            <a href="<?php echo e($url('kotakMasuk')); ?>" class="">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.500 3.500a2.100 2.100 0 0 1 3 3L7 19l-4 1 1-4L16.500 3.500z"/></svg>
                Kotak Masuk Cerita
            </a>
            <a href="<?php echo e($url('jadwal')); ?>" class="">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>
                Jadwal Konseling
            </a>
            <a href="<?php echo e($url('profil')); ?>" class="is-active" aria-current="page">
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
            <span class="title">Ruang konseling �?� Konselor</span>

            <a href="<?php echo e($url('profil')); ?>" class="profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                <span>
                    <strong><?php echo e($nama); ?></strong>
                    <small><?php echo e($jabatan); ?></small>
                </span>
            </a>
        </header>

        <main class="content">
            <h1 class="page-title">Profil Akun</h1>
            <p class="page-sub">Informasi akun konselor.</p>

            <?php if(session('success')): ?>
                <div style="margin-top:16px; padding:10px 14px; border-radius:8px; background:#e4f3ea; font-size:.7rem; color:#25613f;"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:22px; align-items:start;">
                <section class="card" style="margin-top:0;">
                    <h2>Informasi Akun</h2>
                    <dl class="facts" style="grid-template-columns:1fr;">
                        <div class="fact"><dt>Username</dt><dd><?php echo e($user->username ?? '-'); ?></dd></div>
                        <div class="fact"><dt>Email</dt><dd><?php echo e($user->email ?? '-'); ?></dd></div>
                        <div class="fact"><dt>Nama</dt><dd><?php echo e($counselor?->name ?? '-'); ?></dd></div>
                        <div class="fact"><dt>NIP</dt><dd><?php echo e($counselor?->nip ?? $counselor?->employee_number ?? '-'); ?></dd></div>
                    </dl>
                </section>

                <section class="card" style="margin-top:0;">
                    <h2>Ubah Password</h2>
                    <p style="font-size:.7rem; color:var(--muted); margin-bottom:16px;">Masukkan password lama dan password baru Anda.</p>

                    <?php if(session('success')): ?>
                        <div class="ok" style="margin-bottom:12px; padding:10px 12px; border-radius:10px; background:#e4f3ea; color:#25613f; font-size:.75rem;"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e($url('ubah_password')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="field" style="margin-bottom:14px;">
                            <label for="current_password" style="display:block; font-size:.7rem; font-weight:600; margin-bottom:6px; color:var(--text);">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password" required style="width:100%; height:38px; padding:0 12px; border-radius:10px; border:1px solid var(--border); font-family:inherit; font-size:.8rem;">
                            <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err" style="margin-top:6px; font-size:.7rem; color:#d6453f;"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="field" style="margin-bottom:14px;">
                            <label for="password" style="display:block; font-size:.7rem; font-weight:600; margin-bottom:6px; color:var(--text);">Password Baru</label>
                            <input type="password" id="password" name="password" required style="width:100%; height:38px; padding:0 12px; border-radius:10px; border:1px solid var(--border); font-family:inherit; font-size:.8rem;">
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err" style="margin-top:6px; font-size:.7rem; color:#d6453f;"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="field" style="margin-bottom:14px;">
                            <label for="password_confirmation" style="display:block; font-size:.7rem; font-weight:600; margin-bottom:6px; color:var(--text);">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required style="width:100%; height:38px; padding:0 12px; border-radius:10px; border:1px solid var(--border); font-family:inherit; font-size:.8rem;">
                        </div>
                        <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:18px;">
                            <button type="submit" class="btn-save" style="padding:9px 16px; border-radius:10px; font-size:.75rem; font-weight:600; cursor:pointer; font-family:inherit; border:1px solid var(--navy); background:var(--navy); color:#fff;">Simpan</button>
                        </div>
                    </form>
                </section>
            </div>
        </main>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\dengar-id\resources\views/counselor/profile/index.blade.php ENDPATH**/ ?>