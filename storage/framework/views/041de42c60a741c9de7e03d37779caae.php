<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Form Hasil Konseling — Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php
        $routeNames = [
            'beranda'    => 'counselor.dashboard',
            'kotakMasuk' => 'counselor.stories.index',
            'jadwal'     => 'counselor.schedules.index',
            'profil'     => 'counselor.profile',
            'logout'     => 'logout',
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        $active = 'jadwal';
        $nama = $nama ?? (auth()->user()->counselor?->name ?? auth()->user()->username ?? 'Konselor');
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

        .form-card {
            margin-top: 22px;
            padding: 24px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid #e6ebf5;
            box-shadow: 0 1px 2px rgba(47, 61, 94, .04), 0 8px 22px rgba(47, 61, 94, .04);
        }

        .form-card h2 { font-size: .95rem; font-weight: 700; color: var(--navy); }

        .field { margin-top: 18px; }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-size: .62rem;
            font-weight: 600;
            color: var(--navy);
        }

        .control {
            width: 100%;
            font-family: var(--sans);
            font-size: .66rem;
            color: var(--navy);
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            padding: 10px 14px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .control:focus {
            border-color: #8fa3d6;
            box-shadow: 0 0 0 3px rgba(143, 163, 214, .25);
        }

        textarea.control { min-height: 100px; resize: vertical; line-height: 1.6; }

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

        .btn-light {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 36px;
            padding: 0 20px;
            border-radius: 8px;
            background: #fff;
            border: 1px solid var(--border);
            font-size: .62rem;
            font-weight: 600;
            color: var(--navy);
        }

        .alert-ok { margin-top: 16px; padding: 10px 14px; border-radius: 8px; background: #e4f3ea; font-size: .64rem; color: #25613f; }

        .actions { margin-top: 22px; display: flex; gap: 10px; flex-wrap: wrap; }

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

        <div class="nav-label">Ruang Konselor</div>

        <nav class="nav" aria-label="Menu konselor">
            <a href="<?php echo e($url('beranda')); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                Beranda
            </a>
            <a href="<?php echo e($url('kotakMasuk')); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.500 3.500a2.100 2.100 0 0 1 3 3L7 19l-4 1 1-4L16.500 3.500z"/></svg>
                Kotak Masuk Cerita
            </a>
            <a href="<?php echo e($url('jadwal')); ?>" class="is-active" aria-current="page">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>
                Jadwal Konseling
            </a>
            <a href="<?php echo e($url('profil')); ?>">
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
            <span class="title">Ruang konseling — Konselor</span>
            <a href="<?php echo e($url('profil')); ?>" class="profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                <span>
                    <strong><?php echo e($nama); ?></strong>
                    <small><?php echo e($jabatan); ?></small>
                </span>
            </a>
        </header>

        <main class="content">
            <h1 class="page-title">Form Hasil Konseling</h1>
            <p class="page-sub">Simpan evaluasi sesi dan catatan untuk <?php echo e($student->user?->username ?? $student->name ?? 'siswa'); ?>.</p>

            <?php if(session('success')): ?>
                <div class="alert-ok" role="status"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <section class="form-card">
                <h2>Detail Sesi</h2>

                <form method="POST" action="<?php echo e(route('counselor.progress.store', $student)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php if(request('follow_up_id')): ?>
                        <input type="hidden" name="follow_up_id" value="<?php echo e(request('follow_up_id')); ?>">
                    <?php endif; ?>

                    <div class="field">
                        <label for="title">Judul Sesi</label>
                        <input type="text" id="title" name="title" class="control" value="<?php echo e(old('title')); ?>" required>
                    </div>

                    <div class="field">
                        <label for="session_date">Tanggal</label>
                        <input type="date" id="session_date" name="session_date" class="control" value="<?php echo e(old('session_date')); ?>" required>
                    </div>

                    <div class="field">
                        <label for="progress_status">Status Progress</label>
                        <select id="progress_status" name="progress_status" class="control" required>
                            <option value="Pemahaman Awal">Pemahaman Awal</option>
                            <option value="Membaik">Membaik</option>
                            <option value="Memburuk">Memburuk</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="notes">Catatan Detail Bimbingan</label>
                        <textarea id="notes" name="notes" class="control"><?php echo e(old('notes')); ?></textarea>
                    </div>

                    <div class="field">
                        <label for="next_schedule_date">Tanggal Jadwal Selanjutnya</label>
                        <input type="date" id="next_schedule_date" name="next_schedule_date" class="control" value="<?php echo e(old('next_schedule_date')); ?>">
                    </div>

                    <div class="field">
                        <label for="next_schedule">Catatan Jadwal Selanjutnya (opsional)</label>
                        <input type="text" id="next_schedule" name="next_schedule" class="control" value="<?php echo e(old('next_schedule')); ?>" placeholder="Mis. '10.00 WIB - Ruang BK'">
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn-dark">Simpan Hasil Konseling</button>
                        <a href="<?php echo e(route('counselor.schedules.index')); ?>" class="btn-light">Kembali</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</div>
</body>
</html><?php /**PATH C:\dengar-id\resources\views\counselor\progress\create.blade.php ENDPATH**/ ?>