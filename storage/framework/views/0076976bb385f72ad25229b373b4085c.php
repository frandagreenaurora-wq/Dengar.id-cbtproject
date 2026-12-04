<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Data Siswa — Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">


    <?php
        $routeNames = [
            'beranda'  => 'admin.dashboard',
            'siswa'    => 'admin.students.index',
            'data'     => 'admin.students.data',
            'simpan'   => 'admin.students.store',
            'perbarui' => 'admin.students.update',
            'hapus'    => 'admin.students.destroy',
            'export'   => 'admin.students.export',
            'import'   => 'admin.students.import',
            'konselor' => 'admin.counselors.index',
            'kategori' => 'admin.story-categories.index',
            'profil'   => 'admin.dashboard',
            'logout'   => 'logout',
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        // ---------- Data (kirim dari controller; nilai di bawah hanyalah cadangan/contoh) ----------
        $active  = $active ?? 'siswa';
        $nama    = $nama ?? (auth()->user()->name ?? 'Admin');
        $jabatan = $jabatan ?? 'Admin sekolah';

        // Pilihan rayon pada pop up "Tambah Siswa" (kirim dari controller untuk data asli)
        $rayonList = $rayonList ?? ['Cirurug 3', 'Ciawi 1', 'Tajur 2', 'Cicurug 1', 'Cicurug 2', 'Wikrama 1'];

        // Helper: isian lama (old) & pesan error hanya untuk form yang sedang dikirim ('tambah' / 'ubah')
        $ov = fn ($k, $d = null, $f = 'tambah') => old('_form') === $f ? old($k, $d) : $d;
        $er = fn ($k, $f = 'tambah') => (old('_form') === $f && $errors->has($k)) ? $errors->first($k) : null;

        // Data contoh, hanya dipakai bila route 'data' (Yajra) belum tersedia
        $siswaContoh = $siswaContoh ?? [
            ['id' => 1, 'nama' => 'Nadia Putri',    'email' => 'nadia@smkwikrama.sch.id',  'nis' => '12309876', 'rayon' => 'Cirurug 3'],
            ['id' => 2, 'nama' => 'Ahmad Fauzan',   'email' => 'ahmad@smkwikrama.sch.id',  'nis' => '12309877', 'rayon' => 'Ciawi 1',   ],
            ['id' => 3, 'nama' => 'Siti Aisyah',    'email' => 'siti@smkwikrama.sch.id',   'nis' => '12309878', 'rayon' => 'Tajur 2',   ],
            ['id' => 4, 'nama' => 'Rizky Pratama',  'email' => 'rizky@smkwikrama.sch.id',  'nis' => '12309879', 'rayon' => 'Cicurug 1'],
            ['id' => 5, 'nama' => 'Dinda Maharani', 'email' => 'dinda@smkwikrama.sch.id',  'nis' => '12309880', 'rayon' => 'Cicurug 2'],
            ['id' => 6, 'nama' => 'Fajar Maulana',  'email' => 'fajar@smkwikrama.sch.id',  'nis' => '12309881', 'rayon' => 'Wikrama 1'],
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
            --danger: #c64540;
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

        .page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .page-title { font-size: 1.4rem; font-weight: 700; color: var(--navy); }
        .page-sub { margin-top: 6px; font-size: .7rem; color: var(--muted); }

        .head-actions { display: flex; gap: 12px; flex: none; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px;
            padding: 0 26px;
            border-radius: 9px;
            font-family: var(--sans);
            font-size: .64rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: background .15s ease;
        }

        .btn:focus-visible { outline: 2px solid #8fa3d6; outline-offset: 3px; }

        .btn-light { background: #fff; color: var(--navy); border: 1px solid #d6ddec; }
        .btn-light:hover { background: #f5f7fc; }

        .btn-dark { background: var(--navy); color: #fff; border: 1px solid var(--navy); }
        .btn-dark:hover { background: #26324f; }

        .btn-danger { background: var(--danger); color: #fff; border: 1px solid var(--danger); }
        .btn-danger:hover { background: #ac3732; }

        .alert-ok {
            margin-top: 16px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #e4f3ea;
            font-size: .64rem;
            color: #25613f;
        }

        /* ---------- Table card ---------- */
        .table-card {
            margin-top: 22px;
            padding: 20px 20px 18px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 1px 2px rgba(47, 61, 94, .04), 0 8px 22px rgba(47, 61, 94, .05);
        }

        .toolbar { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }

        .search {
            position: relative;
            width: 100%;
            max-width: 220px;
            flex: 1 1 220px;
        }

        .search svg {
            position: absolute;
            left: 13px;
            top: 50%;
            width: 13px;
            height: 13px;
            transform: translateY(-50%);
            color: var(--navy);
            pointer-events: none;
        }

        .field {
            width: 100%;
            height: 36px;
            font-family: var(--sans);
            font-size: .62rem;
            color: var(--navy);
            background: #f5f7fc;
            border: 1px solid #e1e7f3;
            border-radius: 9px;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .field:focus { border-color: #8fa3d6; box-shadow: 0 0 0 3px rgba(143, 163, 214, .25); }
        .search .field { padding: 0 14px 0 34px; }
        .search .field::placeholder { color: #7d89a3; }

        .select-wrap { position: relative; width: 140px; flex: none; }

        .select-wrap select.field {
            padding: 0 32px 0 14px;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
        }

        .select-wrap svg {
            position: absolute;
            right: 12px;
            top: 50%;
            width: 11px;
            height: 11px;
            transform: translateY(-50%);
            color: var(--navy);
            pointer-events: none;
        }

        .table-scroll { overflow-x: auto; }

        table.dataTable {
            width: 100% !important;
            border-collapse: separate;
            border-spacing: 0;
            font-size: .62rem;
        }

        table.dataTable thead th {
            padding: 13px 16px;
            background: #eef3fc;
            text-align: left;
            font-size: .56rem;
            font-weight: 600;
            color: var(--navy);
            white-space: nowrap;
            border: 0;
        }

        table.dataTable thead th:first-child { border-radius: 8px 0 0 8px; }
        table.dataTable thead th:last-child  { border-radius: 0 8px 8px 0; }

        table.dataTable thead th.sorting,
        table.dataTable thead th.sorting_asc,
        table.dataTable thead th.sorting_desc { cursor: pointer; }

        table.dataTable thead th.sorting_asc::after  { content: " ↑"; color: var(--muted); }
        table.dataTable thead th.sorting_desc::after { content: " ↓"; color: var(--muted); }

        table.dataTable tbody td {
            padding: 17px 16px;
            color: var(--text);
            border-bottom: 1px solid #edf0f7;
            vertical-align: middle;
        }

        table.dataTable tbody tr:last-child td { border-bottom: 0; }
        table.dataTable tbody tr:hover td { background: #fafbfe; }
        table.dataTable tbody td:first-child { color: var(--navy); font-weight: 500; }
        table.dataTable td.dataTables_empty { text-align: center; color: var(--muted); padding: 28px 16px; }

        .pill {
            display: inline-block;
            min-width: 54px;
            padding: 5px 14px;
            border-radius: 999px;
            text-align: center;
            font-size: .54rem;
            font-weight: 500;
        }

        .pill.aktif    { background: #dff2e6; color: #25613f; }
        .pill.nonaktif { background: #e3e9f7; color: var(--navy); }

        .aksi { display: flex; align-items: center; gap: 22px; }

        .aksi a, .aksi button {
            padding: 0;
            border: 0;
            background: none;
            font-family: var(--sans);
            font-size: .58rem;
            cursor: pointer;
        }

        .aksi .ubah  { font-weight: 700; color: var(--navy); }
        .aksi .hapus { font-weight: 500; color: var(--text); }
        .aksi a:hover, .aksi button:hover { text-decoration: underline; }
        .aksi .hapus:hover { color: var(--danger); }
        .aksi a:focus-visible, .aksi button:focus-visible { outline: 2px solid #8fa3d6; outline-offset: 2px; border-radius: 3px; }

        /* Footer: info + pagination */
        .table-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px;
        }

        .dataTables_info { font-size: .56rem; color: var(--muted); }

        .dataTables_paginate { display: flex; gap: 6px; }
        .dataTables_paginate span { display: flex; gap: 6px; }

        .dataTables_paginate .paginate_button {
            min-width: 30px;
            height: 30px;
            padding: 0 10px;
            display: inline-grid;
            place-items: center;
            border-radius: 7px;
            background: transparent;
            font-size: .58rem;
            font-weight: 600;
            color: var(--navy);
            cursor: pointer;
            user-select: none;
        }

        .dataTables_paginate .paginate_button:hover { background: #f0f3fa; }
        .dataTables_paginate .paginate_button.current { background: #e1e8f8; }
        .dataTables_paginate .paginate_button.disabled { opacity: .4; cursor: default; }
        .dataTables_paginate .paginate_button.disabled:hover { background: transparent; }

        /* Dialog hapus */
        dialog {
            margin: auto;
            width: min(92vw, 360px);
            padding: 22px;
            border: 0;
            border-radius: 14px;
            color: var(--text);
            box-shadow: 0 24px 60px rgba(30, 40, 80, .25);
        }

        dialog::backdrop { background: rgba(30, 40, 70, .35); }
        dialog h3 { font-size: .9rem; color: var(--navy); }
        dialog p { margin-top: 10px; font-size: .64rem; line-height: 1.6; color: var(--muted); }
        dialog .dlg-actions { margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px; }
        dialog .btn { height: 34px; padding: 0 20px; }

        /* Dialog Tambah Siswa */
        dialog.dlg-modal {
            width: min(92vw, 520px);
            padding: 0;
            border-radius: 16px;
            overflow: visible;
        }

        dialog.dlg-modal::backdrop {
            background: rgba(222, 229, 244, .55);
            -webkit-backdrop-filter: blur(2px);
                    backdrop-filter: blur(2px);
        }

        dialog.dlg-modal .dlg-box { padding: 26px 28px 26px; }

        dialog.dlg-modal .dlg-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        dialog.dlg-modal h3 { font-size: 1.1rem; font-weight: 700; color: var(--navy); }
        dialog.dlg-modal .dlg-sub { margin-top: 6px; font-size: .6rem; color: var(--muted); }

        .dlg-close {
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: var(--navy);
            cursor: pointer;
        }

        .dlg-close:hover { background: #f0f3fa; }
        .dlg-close:focus-visible { outline: 2px solid #8fa3d6; }
        .dlg-close svg { width: 13px; height: 13px; }

        .dlg-form { margin-top: 20px; }

        .dlg-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 18px;
        }

        .dlg-field label {
            display: block;
            margin-bottom: 7px;
            font-size: .58rem;
            font-weight: 600;
            color: var(--navy);
        }

        .dlg-form .field { background: #fff; border-color: #dfe5f1; padding: 0 14px; height: 38px; }
        .dlg-form .field::placeholder { color: #7d89a3; }
        .dlg-form .field.is-invalid { border-color: var(--danger); }
        .dlg-form .select-wrap { width: 100%; }
        .dlg-form select.field { padding-right: 34px; }
        .dlg-form select.field.is-empty { color: #7d89a3; }

        .pw-wrap { position: relative; }
        .pw-wrap .field { padding-right: 40px; }

        .pw-toggle {
            position: absolute;
            top: 0;
            right: 0;
            width: 38px;
            height: 100%;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: var(--navy);
            cursor: pointer;
        }

        .pw-toggle:focus-visible { outline: 2px solid #8fa3d6; }
        .pw-toggle svg { width: 14px; height: 14px; }

        .field-err { margin-top: 5px; font-size: .54rem; color: var(--danger); }

        .dlg-note {
            margin-top: 18px;
            padding: 12px 14px;
            border-radius: 8px;
            background: #eef2fa;
            font-size: .56rem;
            line-height: 1.5;
            color: var(--muted);
        }

        dialog.dlg-modal .dlg-actions { margin-top: 26px; gap: 12px; }
        dialog.dlg-modal .dlg-actions .btn { height: 36px; padding: 0 28px; }

        @media (max-width: 560px) {
            dialog.dlg-modal .dlg-box { padding: 22px 18px; }
            .dlg-grid { grid-template-columns: 1fr; }
            dialog.dlg-modal .dlg-actions .btn { flex: 1; padding: 0 12px; }
        }

        /* Responsive */
        @media (max-width: 980px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { display: none; }
        }

        @media (max-width: 640px) {
            .topbar .title { display: none; }
            .topbar { justify-content: flex-end; }
            .content { padding: 20px 16px 32px; }
            .page-head { flex-direction: column; }
            .head-actions { width: 100%; }
            .head-actions .btn { flex: 1; padding: 0 12px; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .search { max-width: none; }
            .select-wrap { width: 100%; }
            .table-foot { flex-direction: column; align-items: flex-start; }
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

        <div class="nav-label">Ruang Admin</div>

        <nav class="nav" aria-label="Menu admin">
            <a href="<?php echo e($url('beranda')); ?>" class="<?php echo e($active === 'beranda' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
                Beranda
            </a>
            <a href="<?php echo e($url('siswa')); ?>" class="<?php echo e($active === 'siswa' ? 'is-active' : ''); ?>" aria-current="<?php echo e($active === 'siswa' ? 'page' : 'false'); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.500"/><path d="M2.500 20c0-3.500 2.900-5.500 6.500-5.500s6.500 2 6.500 5.500"/><path d="M16 4.500a3.500 3.500 0 0 1 0 7"/><path d="M18 14.800c2.100.7 3.500 2.500 3.500 5.200"/></svg>
                Data Siswa
            </a>
            <a href="<?php echo e($url('konselor')); ?>" class="<?php echo e($active === 'konselor' ? 'is-active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                Data Konselor
            </a>
            <a href="<?php echo e($url('kategori')); ?>" class="<?php echo e($active === 'kategori' ? 'is-active' : ''); ?>">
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
            <span class="title">Administrasi sekolah</span>

            <a href="<?php echo e($url('profil')); ?>" class="profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                <span>
                    <strong><?php echo e($nama); ?></strong>
                    <small><?php echo e($jabatan); ?></small>
                </span>
            </a>
        </header>

        <main class="content">
            <div class="page-head">
                <div>
                    <h1 class="page-title">Data Siswa</h1>
                    <p class="page-sub">Kelola akun siswa dan informasi identitas sekolah.</p>
                </div>

                <div class="head-actions">
                    <button type="button" class="btn btn-light" id="btnImport" aria-haspopup="dialog">Import Excel</button>
                    <a href="<?php echo e($url('export')); ?>" class="btn btn-light">Export Excel</a>
                    <button type="button" class="btn btn-dark" id="btnTambah" aria-haspopup="dialog">+ Tambah Siswa</button>
                </div>
            </div>

            <?php if(session('success')): ?>
                <div class="alert-ok" role="status"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <section class="table-card">
                <div class="toolbar">
                    <div class="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.500-3.500"/></svg>
                        <input type="search" id="cari" class="field" placeholder="Cari nama, NIS, atau rayon..." aria-label="Cari siswa" autocomplete="off">
                    </div>

                </div>

                <div class="table-scroll">
                    <table id="tabelSiswa" class="dataTable">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NIS</th>
                                <th>Rayon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</div>


<form id="formHapus" method="POST" action="#" hidden>
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>


<dialog id="dlgTambah" class="dlg-modal" aria-labelledby="tambahJudul">
    <div class="dlg-box">
        <div class="dlg-head">
            <div>
                <h3 id="tambahJudul">Tambah Siswa</h3>
                <p class="dlg-sub">Lengkapi data untuk membuat akun sekolah.</p>
            </div>
            <button type="button" class="dlg-close" id="tambahTutup" aria-label="Tutup">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.400" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <form method="POST" action="<?php echo e($url('simpan')); ?>" id="formTambah" class="dlg-form" novalidate>
            <?php echo csrf_field(); ?>
            <input type="hidden" name="_form" value="tambah">

            <div class="dlg-grid">
                <div class="dlg-field">
                    <label for="t_nama">Nama Lengkap</label>
                    <input type="text" id="t_nama" name="nama" class="field <?php echo e($er('nama', 'tambah') ? 'is-invalid' : ''); ?>"
                           value="<?php echo e($ov('nama', null, 'tambah')); ?>" placeholder="Masukkan nama lengkap" autocomplete="off" required>
                    <?php if($er('nama', 'tambah')): ?> <div class="field-err"><?php echo e($er('nama', 'tambah')); ?></div> <?php endif; ?>
                </div>

                <div class="dlg-field">
                    <label for="t_email">Email</label>
                    <input type="email" id="t_email" name="email" class="field <?php echo e($er('email', 'tambah') ? 'is-invalid' : ''); ?>"
                           value="<?php echo e($ov('email', null, 'tambah')); ?>" placeholder="nama@smkwikrama.sch.id" autocomplete="off" required>
                    <?php if($er('email', 'tambah')): ?> <div class="field-err"><?php echo e($er('email', 'tambah')); ?></div> <?php endif; ?>
                </div>

                <div class="dlg-field">
                    <label for="t_nis">NIS</label>
                    <input type="text" id="t_nis" name="nis" class="field <?php echo e($er('nis', 'tambah') ? 'is-invalid' : ''); ?>"
                           value="<?php echo e($ov('nis', null, 'tambah')); ?>" placeholder="Masukkan NIS" inputmode="numeric" autocomplete="off" required>
                    <?php if($er('nis', 'tambah')): ?> <div class="field-err"><?php echo e($er('nis', 'tambah')); ?></div> <?php endif; ?>
                </div>

                <div class="dlg-field">
                    <label for="t_rayon">Rayon</label>
                    <div class="select-wrap">
                        <select id="t_rayon" name="rayon" class="field <?php echo e($ov('rayon', null, 'tambah') ? '' : 'is-empty'); ?> <?php echo e($er('rayon', 'tambah') ? 'is-invalid' : ''); ?>" required>
                            <option value="" disabled <?php echo e($ov('rayon', null, 'tambah') ? '' : 'selected'); ?>>Pilih rayon</option>
                            <?php $__currentLoopData = $rayonList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($r); ?>" <?php echo e($ov('rayon', null, 'tambah') === $r ? 'selected' : ''); ?>><?php echo e($r); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.600" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                    </div>
                    <?php if($er('rayon', 'tambah')): ?> <div class="field-err"><?php echo e($er('rayon', 'tambah')); ?></div> <?php endif; ?>
                </div>

                <div class="dlg-field">
                    <label for="t_password">Kata Sandi</label>
                    <div class="pw-wrap">
                        <input type="password" id="t_password" name="password" class="field <?php echo e($er('password', 'tambah') ? 'is-invalid' : ''); ?>"
                               placeholder="Buat kata sandi awal" autocomplete="new-password" minlength="8" required>
                        <button type="button" class="pw-toggle" id="pwToggle" aria-label="Tampilkan kata sandi">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.600-7 10-7 10 7 10 7-3.600 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <?php if($er('password', 'tambah')): ?> <div class="field-err"><?php echo e($er('password', 'tambah')); ?></div> <?php endif; ?>
                </div>

            </div>

            <div class="dlg-actions">
                <button type="button" class="btn btn-light" id="tambahBatal">Batal</button>
                <button type="submit" class="btn btn-dark">Tambah Siswa</button>
            </div>
        </form>
    </div>
</dialog>


<dialog id="dlgUbah" class="dlg-modal" aria-labelledby="ubahJudul">
    <div class="dlg-box">
        <div class="dlg-head">
            <div>
                <h3 id="ubahJudul">Ubah Siswa</h3>
                <p class="dlg-sub">Perbarui data akun sekolah yang dipilih.</p>
            </div>
            <button type="button" class="dlg-close" id="ubahTutup" aria-label="Tutup">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.400" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <form method="POST" action="#" id="formUbah" class="dlg-form" novalidate>
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <input type="hidden" name="_form" value="ubah">
            <input type="hidden" name="_id" id="u_id" value="<?php echo e($ov('_id', null, 'ubah')); ?>">

            <div class="dlg-grid">
                <div class="dlg-field">
                    <label for="u_nama">Nama Lengkap</label>
                    <input type="text" id="u_nama" name="nama" class="field <?php echo e($er('nama', 'ubah') ? 'is-invalid' : ''); ?>"
                           value="<?php echo e($ov('nama', null, 'ubah')); ?>" placeholder="Masukkan nama lengkap" autocomplete="off" required>
                    <?php if($er('nama', 'ubah')): ?> <div class="field-err"><?php echo e($er('nama', 'ubah')); ?></div> <?php endif; ?>
                </div>

                <div class="dlg-field">
                    <label for="u_email">Email</label>
                    <input type="email" id="u_email" name="email" class="field <?php echo e($er('email', 'ubah') ? 'is-invalid' : ''); ?>"
                           value="<?php echo e($ov('email', null, 'ubah')); ?>" placeholder="nama@smkwikrama.sch.id" autocomplete="off" required>
                    <?php if($er('email', 'ubah')): ?> <div class="field-err"><?php echo e($er('email', 'ubah')); ?></div> <?php endif; ?>
                </div>

                <div class="dlg-field">
                    <label for="u_nis">NIS</label>
                    <input type="text" id="u_nis" name="nis" class="field <?php echo e($er('nis', 'ubah') ? 'is-invalid' : ''); ?>"
                           value="<?php echo e($ov('nis', null, 'ubah')); ?>" placeholder="Masukkan NIS" inputmode="numeric" autocomplete="off" required>
                    <?php if($er('nis', 'ubah')): ?> <div class="field-err"><?php echo e($er('nis', 'ubah')); ?></div> <?php endif; ?>
                </div>

                <div class="dlg-field">
                    <label for="u_rayon">Rayon</label>
                    <div class="select-wrap">
                        <select id="u_rayon" name="rayon" class="field <?php echo e($ov('rayon', null, 'ubah') ? '' : 'is-empty'); ?> <?php echo e($er('rayon', 'ubah') ? 'is-invalid' : ''); ?>" required>
                            <option value="" disabled <?php echo e($ov('rayon', null, 'ubah') ? '' : 'selected'); ?>>Pilih rayon</option>
                            <?php $__currentLoopData = $rayonList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($r); ?>" <?php echo e($ov('rayon', null, 'ubah') === $r ? 'selected' : ''); ?>><?php echo e($r); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.600" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                    </div>
                    <?php if($er('rayon', 'ubah')): ?> <div class="field-err"><?php echo e($er('rayon', 'ubah')); ?></div> <?php endif; ?>
                </div>

                <div class="dlg-field">
                    <label for="u_password">Kata Sandi</label>
                    <div class="pw-wrap">
                        <input type="password" id="u_password" name="password" class="field <?php echo e($er('password', 'ubah') ? 'is-invalid' : ''); ?>"
                               placeholder="Kosongkan jika tidak diubah" autocomplete="new-password" minlength="8">
                        <button type="button" class="pw-toggle" id="uPwToggle" aria-label="Tampilkan kata sandi">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.600-7 10-7 10 7 10 7-3.600 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <?php if($er('password', 'ubah')): ?> <div class="field-err"><?php echo e($er('password', 'ubah')); ?></div> <?php endif; ?>
                </div>

            </div>

            <div class="dlg-note" role="note">Pastikan email dan identitas sekolah sudah benar sebelum menyimpan.</div>

            <div class="dlg-actions">
                <button type="button" class="btn btn-light" id="ubahBatal">Batal</button>
                <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</dialog>


<dialog id="dlgImport" class="dlg-modal" aria-labelledby="importJudul">
    <div class="dlg-box">
        <div class="dlg-head">
            <div>
                <h3 id="importJudul">Import Data Siswa</h3>
                <p class="dlg-sub">Unggah file Excel (.xlsx, .xls, atau .csv) sesuai format kolom.</p>
            </div>
            <button type="button" class="dlg-close" id="importTutup" aria-label="Tutup">×</button>
        </div>

        <form method="POST" action="<?php echo e($url('import')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="dlg-field" style="margin-top:18px;">
                <label for="import_file_siswa">File Excel</label>
                <input type="file" id="import_file_siswa" name="file" accept=".xlsx,.xls,.csv" class="field" style="padding:8px 10px;" required>
                <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="dlg-note" role="note">
                Header kolom: <strong>Nama</strong>, <strong>Email</strong>, <strong>NIS</strong>, <strong>Rayon</strong>, dan <strong>Password</strong> (opsional, default: <code>password123</code>). Email atau NIS yang sudah ada akan dilewati.
            </div>

            <div class="dlg-actions">
                <button type="button" class="btn btn-light" id="importBatal">Batal</button>
                <button type="submit" class="btn btn-dark">Import Data</button>
            </div>
        </form>
    </div>
</dialog>


<dialog id="dlgHapus" aria-labelledby="dlgJudul">
    <h3 id="dlgJudul">Hapus data siswa?</h3>
    <p>Akun <strong id="dlgNama"></strong> akan dihapus. Tindakan ini tidak dapat dibatalkan.</p>
    <div class="dlg-actions">
        <button type="button" class="btn btn-light" id="dlgBatal">Batal</button>
        <button type="button" class="btn btn-danger" id="dlgYa">Ya, Hapus</button>
    </div>
</dialog>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
(function () {
    // ---------- Konfigurasi (diisi otomatis dari blok TEMPEL ROUTE di atas) ----------
    var CFG = {
        dataUrl:  <?php echo json_encode($url('data'), 15, 512) ?>,
        perbaruiUrl: <?php echo json_encode($url('perbarui', '__ID__'), 512) ?>,
        hapusUrl: <?php echo json_encode($url('hapus', '__ID__'), 512) ?>,
        sample:   <?php echo json_encode($siswaContoh, 15, 512) ?>
    };

    var serverMode = CFG.dataUrl !== '#';

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }


    var columns = [
        { data: 'nama' },
        { data: 'nis' },
        { data: 'rayon' },
        {
            data: 'id',
            orderable: false,
            searchable: false,
            render: function (id, type, row) {
                if (type !== 'display') return id;
                return '<div class="aksi">' +
                    '<button type="button" class="ubah"' +
                        ' data-id="' + esc(id) + '"' +
                        ' data-nama="' + esc(row.nama) + '"' +
                        ' data-email="' + esc(row.email) + '"' +
                        ' data-nis="' + esc(row.nis) + '"' +
                         ' data-rayon="' + esc(row.rayon) + '">Ubah</button>' +
                    '<button type="button" class="hapus" data-id="' + esc(id) + '" data-nama="' + esc(row.nama) + '">Hapus</button>' +
                    '</div>';
            }
        }
    ];

    var options = {
        columns: columns,
        order: [],
        pageLength: 10,
        lengthChange: false,
        autoWidth: false,
        dom: 't<"table-foot"ip>',
        pagingType: 'numbers',
        language: {
            info: 'Menampilkan _END_ dari _TOTAL_ siswa',
            infoEmpty: 'Menampilkan 0 dari 0 siswa',
            infoFiltered: '',
            emptyTable: 'Belum ada data siswa.',
            zeroRecords: 'Data siswa tidak ditemukan.',
            processing: 'Memuat...'
        }
    };

    if (serverMode) {
        // ----- Mode Yajra (server-side) -----
        options.processing = true;
        options.serverSide = true;
        options.ajax = {
            url: CFG.dataUrl,
        };
    } else {
        // ----- Mode contoh (client-side) agar tampilan bisa dilihat sebelum route dipasang -----
        options.data = CFG.sample;
    }

    var table = $('#tabelSiswa').DataTable(options);

    // ---------- Pencarian (dengan jeda singkat) ----------
    var timer;
    $('#cari').on('input', function () {
        var val = this.value;
        clearTimeout(timer);
        timer = setTimeout(function () { table.search(val).draw(); }, serverMode ? 350 : 0);
    });


    // ---------- Hapus dengan konfirmasi ----------
    var dlg = document.getElementById('dlgHapus');
    var formHapus = document.getElementById('formHapus');
    var targetUrl = null;

    $('#tabelSiswa').on('click', 'button.hapus', function () {
        var id = $(this).data('id');
        targetUrl = CFG.hapusUrl.replace('__ID__', encodeURIComponent(id));
        document.getElementById('dlgNama').textContent = $(this).data('nama');
        if (dlg.showModal) { dlg.showModal(); } else if (confirm('Hapus data siswa ini?')) { kirimHapus(); }
    });

    document.getElementById('dlgBatal').addEventListener('click', function () { dlg.close(); });
    document.getElementById('dlgYa').addEventListener('click', function () { dlg.close(); kirimHapus(); });

    function kirimHapus() {
        if (!targetUrl || targetUrl === '#') return;   // route hapus belum dipasang
        formHapus.setAttribute('action', targetUrl);
        formHapus.submit();
    }

    // ---------- Pop up Tambah Siswa ----------
    var dlgTambah  = document.getElementById('dlgTambah');
    var formTambah = document.getElementById('formTambah');
    var pwInput    = document.getElementById('t_password');
    var pwToggle   = document.getElementById('pwToggle');
    var selRayon   = document.getElementById('t_rayon');

    function bukaTambah() {
        if (dlgTambah.showModal) { dlgTambah.showModal(); } else { dlgTambah.setAttribute('open', ''); }
        document.getElementById('t_nama').focus();
    }

    function tutupTambah() {
        if (dlgTambah.close) { dlgTambah.close(); } else { dlgTambah.removeAttribute('open'); }
    }

    document.getElementById('btnTambah').addEventListener('click', bukaTambah);
    document.getElementById('tambahTutup').addEventListener('click', tutupTambah);
    document.getElementById('tambahBatal').addEventListener('click', tutupTambah);

    // Klik di luar kotak (area backdrop) menutup pop up
    dlgTambah.addEventListener('click', function (e) {
        if (e.target === dlgTambah) tutupTambah();
    });

    // Bersihkan form setiap kali pop up ditutup
    dlgTambah.addEventListener('close', function () {
        formTambah.reset();
        selRayon.classList.add('is-empty');
        pwInput.type = 'password';
        pwToggle.setAttribute('aria-label', 'Tampilkan kata sandi');
        $(formTambah).find('.is-invalid').removeClass('is-invalid');
        $(formTambah).find('.field-err').remove();
    });

    selRayon.addEventListener('change', function () {
        selRayon.classList.toggle('is-empty', !selRayon.value);
    });

    pwToggle.addEventListener('click', function () {
        var tampil = pwInput.type === 'password';
        pwInput.type = tampil ? 'text' : 'password';
        pwToggle.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });

    // ---------- Pop up Ubah Siswa ----------
    var dlgUbah   = document.getElementById('dlgUbah');
    var formUbah  = document.getElementById('formUbah');
    var uRayon    = document.getElementById('u_rayon');
    var uPw       = document.getElementById('u_password');
    var uPwToggle = document.getElementById('uPwToggle');

    function bukaUbah(d) {
        document.getElementById('u_id').value     = d.id == null ? '' : d.id;
        document.getElementById('u_nama').value   = d.nama || '';
        document.getElementById('u_email').value  = d.email || '';
        document.getElementById('u_nis').value    = d.nis || '';
        uPw.value = '';

        // pastikan rayon siswa ada di pilihan (jika belum, ditambahkan)
        if (d.rayon) {
            var ada = $(uRayon).find('option').filter(function () { return this.value === d.rayon; }).length;
            if (!ada) { $(uRayon).append($('<option>').val(d.rayon).text(d.rayon)); }
        }
        uRayon.value = d.rayon || '';
        uRayon.classList.toggle('is-empty', !uRayon.value);

        formUbah.setAttribute('action', CFG.perbaruiUrl.replace('__ID__', encodeURIComponent(d.id)));

        if (dlgUbah.showModal) { dlgUbah.showModal(); } else { dlgUbah.setAttribute('open', ''); }
        document.getElementById('u_nama').focus();
    }

    function tutupUbah() {
        if (dlgUbah.close) { dlgUbah.close(); } else { dlgUbah.removeAttribute('open'); }
    }

    $('#tabelSiswa').on('click', 'button.ubah', function () {
        var b = this;
        bukaUbah({
            id:     b.getAttribute('data-id'),
            nama:   b.getAttribute('data-nama'),
            email:  b.getAttribute('data-email'),
            nis:    b.getAttribute('data-nis'),
            rayon:  b.getAttribute('data-rayon'),
        });
    });

    document.getElementById('ubahTutup').addEventListener('click', tutupUbah);
    document.getElementById('ubahBatal').addEventListener('click', tutupUbah);

    dlgUbah.addEventListener('click', function (e) {
        if (e.target === dlgUbah) tutupUbah();
    });

    dlgUbah.addEventListener('close', function () {
        formUbah.reset();
        uPw.type = 'password';
        uPwToggle.setAttribute('aria-label', 'Tampilkan kata sandi');
        $(formUbah).find('.is-invalid').removeClass('is-invalid');
        $(formUbah).find('.field-err').remove();
    });

    uRayon.addEventListener('change', function () {
        uRayon.classList.toggle('is-empty', !uRayon.value);
    });

    uPwToggle.addEventListener('click', function () {
        var tampil = uPw.type === 'password';
        uPw.type = tampil ? 'text' : 'password';
        uPwToggle.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });

    // Cegah submit jika route simpan/perbarui belum ditempel (action masih "#")
    [formTambah, formUbah].forEach(function (f) {
        f.addEventListener('submit', function (e) {
            var a = f.getAttribute('action');
            if (!a || a === '#') {
                e.preventDefault();
                alert('Route untuk form ini belum dipasang. Isi nama route di blok "TEMPEL ROUTE".');
            }
        });
    });

    // Jika validasi server gagal, pop up dibuka lagi dengan isian & pesan error
    <?php if($errors->any() && old('_form') === 'tambah'): ?>
        bukaTambah();
    <?php endif; ?>

    <?php if($errors->any() && old('_form') === 'ubah'): ?>
    <?php endif; ?>

    var dlgImport = document.getElementById('dlgImport');
    var btnImport = document.getElementById('btnImport');
    function tutupImport() {
        if (dlgImport.close) { dlgImport.close(); } else { dlgImport.removeAttribute('open'); }
    }
    btnImport.addEventListener('click', function () {
        if (dlgImport.showModal) { dlgImport.showModal(); } else { dlgImport.setAttribute('open', ''); }
    });
    document.getElementById('importTutup').addEventListener('click', tutupImport);
    document.getElementById('importBatal').addEventListener('click', tutupImport);
    dlgImport.addEventListener('click', function (e) {
        if (e.target === dlgImport) tutupImport();
    });
    <?php if($errors->has('file')): ?>
        if (dlgImport.showModal) { dlgImport.showModal(); } else { dlgImport.setAttribute('open', ''); }
    <?php endif; ?>
})();
</script>
</body>
</html>

<?php /**PATH C:\dengar-id\resources\views/admin/students/index.blade.php ENDPATH**/ ?>