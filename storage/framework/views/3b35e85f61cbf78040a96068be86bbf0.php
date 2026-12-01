<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Jadwal Konseling �?" Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php
        $routeNames = [
            'beranda'    => 'counselor.dashboard',      // beranda konselor
            'kotakMasuk' => 'counselor.stories.index',  // kotak masuk cerita
            'jadwal'     => 'counselor.schedules.index',// halaman ini
            'profil'     => 'counselor.profile',      // profil akun (belum ada halaman terpisah)
            'detail'     => 'counselor.stories.show',   // detail cerita (param id)
            'store'      => 'counselor.schedules.store', // simpan jadwal (POST, param followUp)
            'logout'     => 'logout',                   // route logout (method POST)
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        $active = $active ?? 'jadwal';
        $nama = $nama ?? (auth()->user()->name ?? 'Rina Wulandari');
        $jabatan = $jabatan ?? 'Guru BK';

        $statusLabel = [
            'pending'   => 'Menunggu',
            'approved'  => 'Disetujui',
            'rejected'  => 'Ditolak',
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

        /* Tabs */
        .tabs {
            margin-top: 20px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .tab {
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid #d6ddec;
            background: #fff;
            font-size: .6rem;
            font-weight: 600;
            color: var(--navy);
            cursor: pointer;
            transition: background .15s ease;
        }

        .tab:hover { background: #f5f7fc; }
        .tab.is-active { background: var(--navy); color: #fff; border-color: var(--navy); }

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

        .story-meta { display: flex; align-items: center; gap: 14px; min-width: 0; flex-wrap: wrap; }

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
            min-width: 88px;
            padding: 5px 14px;
            border-radius: 999px;
            text-align: center;
            font-size: .55rem;
            font-weight: 500;
        }

        .pill.menunggu  { background: #fbf0c8; color: #7c5d0b; border: 1px solid #f3e3a6; }
        .pill.ditolak   { background: #fbe3e3; color: #a63a3a; border: 1px solid #f4cdcd; }
        .pill.disetujui { background: #dff2e6; color: #25613f; border: 1px solid #c6e4d1; }
        .pill.pemahaman { background: #fbf0c8; color: #7c5d0b; border: 1px solid #f3e3a6; }
        .pill.membaik   { background: #dff2e6; color: #25613f; border: 1px solid #c6e4d1; }
        .pill.memburuk  { background: #fbe3e3; color: #a63a3a; border: 1px solid #f4cdcd; }

        .story h3 { margin-top: 14px; font-size: .95rem; font-weight: 700; color: var(--navy); }

        .story-info { margin-top: 8px; font-size: .6rem; color: var(--muted); }

        /* Panel jadwal */
        .schedule-box {
            margin-top: 14px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #f3f4f6;
            font-size: .6rem;
            color: var(--text);
        }

        .schedule-box strong { color: var(--navy); }

        /* Form */
        .form-box {
            margin-top: 14px;
            padding: 14px;
            border-radius: 10px;
            background: #f8faff;
            border: 1px solid #e3e8f3;
        }

        .form-box label { display: block; font-size: .58rem; font-weight: 600; color: var(--navy); margin-bottom: 6px; }

        .form-box input, .form-box textarea {
            width: 100%;
            max-width: 320px;
            padding: 8px 10px;
            border: 1px solid #d6ddec;
            border-radius: 8px;
            font-family: var(--sans);
            font-size: .6rem;
            color: var(--text);
        }

        .form-box textarea { max-width: 100%; min-height: 70px; resize: vertical; }

        .form-box .row { display: flex; gap: 14px; flex-wrap: wrap; margin-top: 10px; }

        .form-box .btn-save {
            margin-top: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 22px;
            border-radius: 8px;
            background: var(--navy);
            color: #fff;
            border: 0;
            font-family: var(--sans);
            font-size: .6rem;
            font-weight: 600;
            cursor: pointer;
        }

        .form-box .btn-save:hover { background: #26324f; }

        .note { margin-top: 8px; font-size: .56rem; color: var(--muted); }

        .btn-light {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 22px;
            border-radius: 8px;
            background: #fff;
            border: 1px solid #d6ddec;
            font-size: .6rem;
            font-weight: 600;
            color: var(--navy);
            transition: background .15s ease;
        }

        .btn-light:hover { background: #f5f7fc; }

        .story-foot { margin-top: 12px; display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap; }

        .empty {
            padding: 40px 20px;
            border-radius: 14px;
            background: #fff;
            text-align: center;
            font-size: .7rem;
            color: var(--muted);
        }

        .alert-ok { margin-top: 16px; padding: 10px 14px; border-radius: 8px; background: #e4f3ea; font-size: .6rem; color: #25613f; }
        .alert-err { margin-top: 16px; padding: 10px 14px; border-radius: 8px; background: #fbe3e3; font-size: .6rem; color: #a63a3a; }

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
            <a href="<?php echo e($url('kotakMasuk')); ?>" class="<?php echo e($active === 'kotakMasuk' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.500 3.500a2.100 2.100 0 0 1 3 3L7 19l-4 1 1-4L16.500 3.500z"/></svg>
                Kotak Masuk Cerita
            </a>
            <a href="<?php echo e($url('jadwal')); ?>" class="<?php echo e($active === 'jadwal' ? 'is-active' : ''); ?>" aria-current="page">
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
            <h1 class="page-title">Jadwal Konseling</h1>
            <p class="page-sub">Penjadwalan konseling tatap muka di Ruang BK (tanggal saja).</p>

            <?php if(session('success')): ?>
                <div class="alert-ok" role="status"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert-err" role="alert"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <div class="tabs" role="tablist" aria-label="Filter jadwal">
                <button type="button" class="tab is-active" data-view="jadwal" data-filter="all">Semua</button>
                <button type="button" class="tab" data-view="jadwal" data-filter="siap">Siap Dijadwaldan</button>
                <button type="button" class="tab" data-view="jadwal" data-filter="terjadwal">Terjadwal</button>
                <button type="button" class="tab" data-view="hasil">Hasil Konseling</button>
            </div>

            <section class="list" id="jadwalList" aria-label="Daftar jadwal konseling">
                <?php $__empty_1 = true; $__currentLoopData = $followUps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followUp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $consent = $followUp->consent_status ?? 'pending';
                        $isScheduled = $followUp->status === 'scheduled' && $followUp->schedule_date;
                        $filterKey = match (true) {
                            $consent === 'rejected' => 'ditolak',
                            $isScheduled => 'terjadwal',
                            $consent === 'approved' => 'siap',
                            default => 'menunggu',
                        };
                        $consentLabel = match ($consent) {
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            default => 'Menunggu',
                        };
                        $consentPill = match ($consent) {
                            'approved' => 'disetujui',
                            'rejected' => 'ditolak',
                            default => 'menunggu',
                        };
                        $siswaName = $consent === 'approved'
                            ? ($followUp->story?->user?->student?->name ?? $followUp->story?->user?->username ?? 'Siswa')
                            : 'Siswa Anonim';
                    ?>

                    <article class="story" data-filter="<?php echo e($filterKey); ?>">
                        <div class="story-top">
                            <div class="story-meta">
                                <span class="tag"><?php echo e($followUp->story?->category?->name ?? '-'); ?></span>
                            </div>
                            <span class="pill <?php echo e($consentPill); ?>"><?php echo e($consentLabel); ?></span>
                        </div>

                        <h3><?php echo e($followUp->story?->title ?? 'Untitled Story'); ?></h3>
                        <div class="story-info">
                            Siswa: <?php echo e($siswaName); ?>

                            <?php if($followUp->story?->user?->student?->rayon && $consent === 'approved'): ?>
                                �?� Rayon: <?php echo e($followUp->story->user->student->rayon); ?>

                            <?php endif; ?>
                        </div>

                        <?php if($isScheduled): ?>
                            <div class="schedule-box">
                                <strong>Jadwal:</strong> <?php echo e($followUp->schedule_date->format('d F Y')); ?>

                                <div style="margin-top:4px;">Lokasi: Tatap Muka di Ruang BK Sekolah</div>
                                <?php if($followUp->notes): ?>
                                    <div style="margin-top:4px;">Catatan: <?php echo e($followUp->notes); ?></div>
                                <?php endif; ?>
                            </div>
                        <?php elseif($consent === 'pending'): ?>
                            <div class="schedule-box" style="background:#fbf0c8; color:#7c5d0b;">
                                Menunggu persetujuan siswa untuk tindak lanjut.
                            </div>
                        <?php elseif($consent === 'rejected'): ?>
                            <div class="schedule-box" style="background:#fbe3e3; color:#a63a3a;">
                                Siswa menolak permintaan tindak lanjut.
                            </div>
                        <?php endif; ?>

                        <?php if($consent === 'approved'): ?>
                            <?php if(! \App\Models\StudentProgress::where('follow_up_id', $followUp->id)->exists()): ?>
                            <div class="form-box">
                                <form method="POST" action="<?php echo e($url('store', $followUp)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <div class="row">
                                        <div>
                                            <label for="schedule_date_<?php echo e($followUp->id); ?>">Tanggal</label>
                                            <input type="date" id="schedule_date_<?php echo e($followUp->id); ?>" name="schedule_date"
                                                value="<?php echo e(old('schedule_date', $followUp->schedule_date?->format('Y-m-d'))); ?>" required>
                                        </div>
                                    </div>
                                    <div style="margin-top:10px;">
                                        <label for="notes_<?php echo e($followUp->id); ?>">Catatan / Instruksi</label>
                                        <textarea id="notes_<?php echo e($followUp->id); ?>" name="notes"><?php echo e(old('notes', $followUp->notes)); ?></textarea>
                                    </div>
                                    <p class="note">Lokasi: Tatap Muka di Ruang BK Sekolah</p>
                                    <button type="submit" class="btn-save"><?php echo e($isScheduled ? 'Perbarui Jadwal' : 'Simpan Jadwal'); ?></button>
                                </form>
                            </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <div class="story-foot">
                            <a href="<?php echo e($url('detail', $followUp->story_id)); ?>" class="btn-light">Lihat Detail Cerita</a>
                            <?php
                                $studentId = $followUp->student_id ?? $followUp->story?->user?->student?->id;
                            ?>
                            <?php if($studentId && $followUp->status === 'scheduled'): ?>
                                <a href="<?php echo e(route('counselor.progress.create', $studentId)); ?>?follow_up_id=<?php echo e($followUp->id); ?>" class="btn-light">Isi Progress</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty">Belum ada follow-up yang ditugaskan.</div>
                <?php endif; ?>
            </section>

            <section class="list" id="hasilList" style="display:none;" aria-label="Daftar hasil konseling">
                <?php $__empty_1 = true; $__currentLoopData = $progresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="story">
                        <div class="story-top">
                            <div class="story-meta">
                                <span class="tag"><?php echo e($p->student?->user?->username ?? $p->student?->name ?? 'Siswa'); ?></span>
                                <span class="code">
                                    <?php echo e($p->session_date?->format('d F Y') ?? $p->date?->format('d F Y') ?? '-'); ?>

                                    <?php if($p->followUp?->story): ?>
                                        • <?php echo e($p->followUp->story->title); ?>

                                    <?php endif; ?>
                                </span>
                            </div>
                            <?php
                                $progressKey = strtolower(str_replace([' ', '_'], '', (string) $p->progress_status));
                                $progressPill = match ($progressKey) {
                                    'pemahamanawal', 'initialunderstanding' => 'pemahaman',
                                    'membaik', 'improving' => 'membaik',
                                    'memburuk', 'worsening' => 'memburuk',
                                    default => 'disetujui',
                                };
                            ?>
                            <span class="pill <?php echo e($progressPill); ?>"><?php echo e($p->progress_status); ?></span>
                        </div>

                        <h3><?php echo e($p->title); ?></h3>
                        <?php if($p->notes): ?>
                            <p style="margin-top:10px; max-width:90%; font-size:.6rem; line-height:1.6; color:var(--text);"><strong style="color:var(--navy);">Catatan:</strong> <?php echo e($p->notes); ?></p>
                        <?php endif; ?>
                    </article>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty">Belum ada hasil konseling yang disimpan.</div>
                <?php endif; ?>
            </section>
        </main>
    </div>
</div>

<script>
    (function () {
        var tabs = document.querySelectorAll('.tab');
        var cards = document.querySelectorAll('#jadwalList .story[data-filter]');
        var jadwalList = document.getElementById('jadwalList');
        var hasilList = document.getElementById('hasilList');

        function showJadwal(filter) {
            jadwalList.style.display = '';
            hasilList.style.display = 'none';
            cards.forEach(function (card) {
                if (filter === 'all' || card.getAttribute('data-filter') === filter) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                tabs.forEach(function (t) { t.classList.remove('is-active'); });
                tab.classList.add('is-active');
                var view = tab.getAttribute('data-view');
                if (view === 'hasil') {
                    jadwalList.style.display = 'none';
                    hasilList.style.display = '';
                } else {
                    showJadwal(tab.getAttribute('data-filter'));
                }
            });
        });

        // initial
        showJadwal('all');

        // if URL has ?tab=hasil, activate Hasil tab
        if (window.location.search.indexOf('tab=hasil') !== -1) {
            var hasilTab = document.querySelector('.tab[data-view="hasil"]');
            if (hasilTab) hasilTab.click();
        }
    })();
</script>
</body>
</html>
<?php /**PATH C:\dengar-id\resources\views\counselor\schedules\index.blade.php ENDPATH**/ ?>