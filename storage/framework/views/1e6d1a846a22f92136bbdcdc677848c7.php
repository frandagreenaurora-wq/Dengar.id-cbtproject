<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Kategori Cerita �?" Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php
        $routeNames = [
            'beranda'  => 'admin.dashboard',
            'kategori' => 'admin.story-categories.index',
            'simpan'   => 'admin.story-categories.store',
            'perbarui' => 'admin.story-categories.update',
            'hapus'    => 'admin.story-categories.destroy',
            'siswa'    => 'admin.students.index',
            'konselor' => 'admin.counselors.index',
            'logout'   => 'logout',
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        $active = 'kategori';
        $nama = auth()->user()->name ?? 'Admin';
        $jabatan = 'Admin sekolah';
    ?>

    <style>
        :root {
            --navy: #2f3d5e; --text: #3a4663; --muted: #6b7794; --bg: #eef2fa;
            --card: #ffffff; --soft: #e9eefb; --border: #e3e8f3; --active: #dfe7fa;
            --danger: #c64540; --sans: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: var(--sans); color: var(--text); background: var(--bg); -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }
        svg { display: block; flex: none; }
        .app { display: grid; grid-template-columns: 224px 1fr; min-height: 100vh; }
        .sidebar { position: sticky; top: 0; height: 100vh; display: flex; flex-direction: column; padding: 22px 18px 20px; background: #fff; border-right: 1px solid var(--border); }
        .brand { display: flex; align-items: center; gap: 9px; padding: 0 4px; font-weight: 700; font-size: 1.02rem; color: var(--navy); }
        .brand svg { width: 18px; height: 18px; }
        .nav-label { margin: 28px 4px 10px; font-size: .58rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: var(--muted); }
        .nav { display: flex; flex-direction: column; gap: 4px; }
        .nav a { display: flex; align-items: center; gap: 12px; padding: 11px 12px; border-radius: 10px; font-size: .72rem; font-weight: 500; color: var(--text); transition: background .15s ease; }
        .nav a svg { width: 15px; height: 15px; }
        .nav a:hover { background: #f3f6fc; }
        .nav a.is-active { background: var(--active); color: var(--navy); font-weight: 600; }
        .safe-card { margin-top: auto; padding: 16px 14px; border-radius: 12px; background: var(--soft); }
        .safe-card .ico { width: 26px; height: 26px; margin-bottom: 10px; display: grid; place-items: center; border-radius: 50%; background: #d8e1f8; color: var(--navy); }
        .safe-card .ico svg { width: 13px; height: 13px; }
        .safe-card strong { display: block; font-size: .7rem; color: var(--navy); }
        .safe-card p { margin-top: 5px; font-size: .58rem; line-height: 1.6; color: var(--muted); }
        .logout-form { margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border); }
        .logout-btn { width: 100%; display: flex; align-items: center; gap: 12px; padding: 10px 12px; border: 0; border-radius: 10px; background: transparent; font-family: var(--sans); font-size: .72rem; font-weight: 500; color: var(--text); cursor: pointer; }
        .logout-btn svg { width: 15px; height: 15px; }
        .logout-btn:hover { background: #f3f6fc; }
        .main { min-width: 0; display: flex; flex-direction: column; }
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 0 24px; height: 62px; background: #fff; border-bottom: 1px solid var(--border); }
        .topbar .title { font-size: .68rem; color: var(--text); }
        .profile { display: flex; align-items: center; gap: 10px; min-width: 146px; padding: 8px 12px; border-radius: 10px; background: #eef2fa; }
        .profile svg { width: 14px; height: 14px; color: var(--navy); }
        .profile strong { display: block; font-size: .64rem; color: var(--navy); }
        .profile small { display: block; margin-top: 2px; font-size: .5rem; color: var(--muted); }
        .content { padding: 28px 28px 40px; max-width: 1000px; width: 100%; }
        .page-title { font-size: 1.4rem; font-weight: 700; color: var(--navy); }
        .page-sub { margin-top: 6px; font-size: .7rem; color: var(--muted); }
        .head-actions { display: flex; gap: 12px; margin-top: 18px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; height: 36px; padding: 0 20px; border-radius: 9px; font-family: var(--sans); font-size: .62rem; font-weight: 600; cursor: pointer; border: 0; }
        .btn-dark { background: var(--navy); color: #fff; }
        .btn-light { background: #fff; color: var(--navy); border: 1px solid #d6ddec; }
        .btn-danger { background: var(--danger); color: #fff; border: 1px solid var(--danger); }
        .alert-ok { margin-top: 16px; padding: 10px 14px; border-radius: 8px; background: #e4f3ea; font-size: .6rem; color: #25613f; }
        .table-card { margin-top: 22px; padding: 20px; border-radius: 16px; background: #fff; box-shadow: 0 1px 2px rgba(47,61,94,.04), 0 6px 18px rgba(47,61,94,.05); }
        .table-scroll { overflow-x: auto; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: .62rem; }
        table thead th { padding: 13px 16px; background: #eef3fc; text-align: left; font-size: .56rem; font-weight: 600; color: var(--navy); white-space: nowrap; border: 0; }
        table thead th:first-child { border-radius: 8px 0 0 8px; }
        table thead th:last-child { border-radius: 0 8px 8px 0; }
        table tbody td { padding: 17px 16px; color: var(--text); border-bottom: 1px solid #edf0f7; vertical-align: middle; }
        table tbody tr:last-child td { border-bottom: 0; }
        table tbody tr:hover td { background: #fafbfe; }
        .aksi { display: flex; align-items: center; gap: 16px; }
        .aksi button { padding: 0; border: 0; background: none; font-family: var(--sans); font-size: .58rem; cursor: pointer; color: var(--navy); font-weight: 600; }
        .aksi button:hover { text-decoration: underline; }
        .aksi .hapus:hover { color: var(--danger); }
        dialog { margin: auto; width: min(92vw, 420px); padding: 22px; border: 0; border-radius: 14px; color: var(--text); box-shadow: 0 24px 60px rgba(30,40,80,.25); }
        dialog::backdrop { background: rgba(30,40,70,.35); }
        dialog h3 { font-size: .9rem; color: var(--navy); }
        dialog p { margin-top: 10px; font-size: .64rem; line-height: 1.6; color: var(--muted); }
        .dlg-actions { margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px; }
        .dlg-actions .btn { height: 34px; padding: 0 20px; }
        dialog.dlg-modal { width: min(92vw, 480px); padding: 22px; }
        .dlg-grid { display: grid; grid-template-columns: 1fr; gap: 14px; margin-top: 16px; }
        .dlg-field label { display: block; margin-bottom: 6px; font-size: .6rem; font-weight: 600; color: var(--navy); }
        .dlg-field .field { width: 100%; height: 38px; padding: 0 12px; border: 1px solid #dfe5f1; border-radius: 9px; font-family: var(--sans); font-size: .7rem; color: var(--text); background: #fff; }
        .dlg-field textarea.field { height: 80px; padding: 10px 12px; resize: vertical; }
        .field-err { margin-top: 5px; font-size: .54rem; color: var(--danger); }
        @media (max-width: 980px) { .app { grid-template-columns: 1fr; } .sidebar { display: none; } }
        @media (max-width: 640px) { .topbar .title { display: none; } .topbar { justify-content: flex-end; } .content { padding: 20px 16px 32px; } }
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
            <a href="<?php echo e($url('beranda')); ?>" class=""><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>Beranda</a>
            <a href="<?php echo e($url('siswa')); ?>" class=""><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.500"/><path d="M2.500 20c0-3.500 2.900-5.500 6.500-5.500s6.500 2 6.500 5.500"/><path d="M16 4.500a3.500 3.500 0 0 1 0 7"/><path d="M18 14.800c2.100.7 3.500 2.500 3.500 5.200"/></svg>Data Siswa</a>
            <a href="<?php echo e($url('konselor')); ?>" class=""><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>Data Konselor</a>
            <a href="<?php echo e($url('kategori')); ?>" class="is-active" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.600 13.400l-7.200 7.200a2 2 0 0 1-2.800 0L3 13V3h10l7.600 7.600a2 2 0 0 1 0 2.800z"/><circle cx="7.500" cy="7.500" r="1.200"/></svg>Kategori Cerita</a>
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
            <a href="<?php echo e($url('profil') ?? '#'); ?>" class="profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                <span><strong><?php echo e($nama); ?></strong><small><?php echo e($jabatan); ?></small></span>
            </a>
        </header>

        <main class="content">
            <div class="page-head">
                <div>
                    <h1 class="page-title">Kategori Cerita</h1>
                    <p class="page-sub">Kelola kategori yang tampil di form tulis cerita siswa.</p>
                </div>
                <div class="head-actions">
                    <button type="button" class="btn btn-dark" id="btnTambah">+ Tambah Kategori</button>
                </div>
            </div>

            <?php if(session('success')): ?>
                <div class="alert-ok" role="status"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <section class="table-card" style="margin-top:22px;">
                <h2 style="font-size:.9rem; font-weight:700; color:var(--navy); margin-bottom:12px;">Ringkasan Cerita per Kategori</h2>
                <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:12px;">
                    <?php $__currentLoopData = $kategoriStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="padding:14px 16px; border-radius:12px; background:var(--soft); border:1px solid var(--border);">
                            <div style="font-size:.56rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:.04em;"><?php echo e($stat->name); ?></div>
                            <div style="margin-top:6px; font-size:1.3rem; font-weight:700; color:var(--navy);"><?php echo e($stat->total); ?></div>
                            <div style="font-size:.54rem; color:var(--muted);">cerita</div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>

            <section class="table-card">
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($category->name); ?></td>
                                    <td>
                                        <div class="aksi">
                                            <button type="button" class="ubah" data-id="<?php echo e($category->id); ?>" data-nama="<?php echo e($category->name); ?>">Ubah</button>
                                            <form method="POST" action="<?php echo e($url('hapus', $category)); ?>" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="hapus" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <div style="margin-top:16px;"><?php echo e($categories->links()); ?></div>
            </section>
        </main>
    </div>
</div>


<dialog id="dlgTambah" class="dlg-modal" aria-labelledby="tambahJudul" style="margin:auto; width:min(92vw,480px); padding:22px; border:0; border-radius:14px; color:var(--text); box-shadow:0 24px 60px rgba(30,40,80,.25);">
    <h3 id="tambahJudul" style="font-size:.9rem; color:var(--navy);">Tambah Kategori</h3>
    <form method="POST" action="<?php echo e($url('simpan')); ?>" class="dlg-grid" style="margin-top:16px;">
        <?php echo csrf_field(); ?>
        <div class="dlg-field">
            <label>Nama</label>
            <input type="text" name="name" required class="field">
        </div>
        <div class="dlg-actions">
            <button type="button" class="btn btn-light" id="tambahBatal">Batal</button>
            <button type="submit" class="btn btn-dark">Simpan</button>
        </div>
    </form>
</dialog>


<dialog id="dlgUbah" class="dlg-modal" aria-labelledby="ubahJudul" style="margin:auto; width:min(92vw,480px); padding:22px; border:0; border-radius:14px; color:var(--text); box-shadow:0 24px 60px rgba(30,40,80,.25);">
    <h3 id="ubahJudul" style="font-size:.9rem; color:var(--navy);">Ubah Kategori</h3>
    <form method="POST" action="#" id="formUbah" class="dlg-grid" style="margin-top:16px;">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="dlg-field">
            <label>Nama</label>
            <input type="text" name="name" id="u_nama" required class="field">
        </div>
        <div class="dlg-actions">
            <button type="button" class="btn btn-light" id="ubahBatal">Batal</button>
            <button type="submit" class="btn btn-dark">Simpan</button>
        </div>
    </form>
</dialog>

<script>
    (function () {
        var dlgTambah = document.getElementById('dlgTambah');
        var dlgUbah = document.getElementById('dlgUbah');
        var formUbah = document.getElementById('formUbah');

        document.getElementById('btnTambah').addEventListener('click', function () {
            if (dlgTambah.showModal) dlgTambah.showModal(); else dlgTambah.setAttribute('open', '');
        });
        document.getElementById('tambahBatal').addEventListener('click', function () {
            if (dlgTambah.close) dlgTambah.close(); else dlgTambah.removeAttribute('open');
        });
        dlgTambah.addEventListener('click', function (e) {
            if (e.target === dlgTambah) { if (dlgTambah.close) dlgTambah.close(); else dlgTambah.removeAttribute('open'); }
        });

        document.querySelectorAll('button.ubah').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('u_nama').value = btn.dataset.nama || '';
                formUbah.setAttribute('action', '<?php echo e($url('perbarui', '__ID__')); ?>'.replace('__ID__', btn.dataset.id));
                if (dlgUbah.showModal) dlgUbah.showModal(); else dlgUbah.setAttribute('open', '');
            });
        });

        document.getElementById('ubahBatal').addEventListener('click', function () {
            if (dlgUbah.close) dlgUbah.close(); else dlgUbah.removeAttribute('open');
        });
        dlgUbah.addEventListener('click', function (e) {
            if (e.target === dlgUbah) { if (dlgUbah.close) dlgUbah.close(); else dlgUbah.removeAttribute('open'); }
        });
    })();
</script>
</body>
</html><?php /**PATH C:\dengar-id\resources\views\admin\story-categories\index.blade.php ENDPATH**/ ?>