<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Konselor �?" Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @php
        $routeNames = [
            'beranda'  => 'admin.dashboard',
            'konselor' => 'admin.counselors.index',
            'data'     => 'admin.counselors.data',
            'simpan'   => 'admin.counselors.store',
            'ubah'     => 'admin.counselors.update',
            'hapus'    => 'admin.counselors.destroy',
            'export'   => 'admin.counselors.export',
            'import'   => 'admin.counselors.import',
            'siswa'    => 'admin.students.index',
            'kategori' => 'admin.story-categories.index',
            'logout'   => 'logout',
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        $active = 'konselor';
        $nama = auth()->user()->name ?? 'Admin';
        $jabatan = 'Admin sekolah';
    @endphp

    <style>
        :root {
            --navy: #2f3d5e; --text: #3a4663; --muted: #6b7794; --bg: #eef2fa;
            --card: #ffffff; --soft: #e9eefb; --border: #e3e8f3; --active: #dfe7fa;
            --sans: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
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
        .alert-ok { margin-top: 16px; padding: 10px 14px; border-radius: 8px; background: #e4f3ea; font-size: .6rem; color: #25613f; }
        .table-card { margin-top: 22px; padding: 20px; border-radius: 16px; background: #fff; box-shadow: 0 1px 2px rgba(47,61,94,.04), 0 6px 18px rgba(47,61,94,.05); }
        .toolbar { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
        .search { position: relative; width: 100%; max-width: 260px; flex: 1 1 260px; }
        .search svg { position: absolute; left: 13px; top: 50%; width: 13px; height: 13px; transform: translateY(-50%); color: var(--navy); pointer-events: none; }
        .field { width: 100%; height: 36px; font-family: var(--sans); font-size: .62rem; color: var(--navy); background: #f5f7fc; border: 1px solid #e1e7f3; border-radius: 9px; outline: none; padding: 0 14px; }
        .search .field { padding: 0 14px 0 34px; }
        .table-scroll { overflow-x: auto; }
        table.dataTable { width: 100% !important; border-collapse: separate; border-spacing: 0; font-size: .62rem; }
        table.dataTable thead th { padding: 13px 16px; background: #eef3fc; text-align: left; font-size: .56rem; font-weight: 600; color: var(--navy); white-space: nowrap; border: 0; }
        table.dataTable thead th:first-child { border-radius: 8px 0 0 8px; }
        table.dataTable thead th:last-child { border-radius: 0 8px 8px 0; }
        table.dataTable tbody td { padding: 17px 16px; color: var(--text); border-bottom: 1px solid #edf0f7; vertical-align: middle; }
        table.dataTable tbody tr:last-child td { border-bottom: 0; }
        table.dataTable tbody tr:hover td { background: #fafbfe; }
        table.dataTable td.dataTables_empty { text-align: center; color: var(--muted); padding: 28px 16px; }
        .pill { display: inline-block; min-width: 54px; padding: 5px 14px; border-radius: 999px; text-align: center; font-size: .54rem; font-weight: 500; }
        .pill.active { background: #dff2e6; color: #25613f; }
        .pill.inactive { background: #e3e9f7; color: var(--navy); }
        .aksi { display: flex; align-items: center; gap: 16px; }
        .aksi button { padding: 0; border: 0; background: none; font-family: var(--sans); font-size: .58rem; cursor: pointer; color: var(--navy); font-weight: 600; }
        .aksi button:hover { text-decoration: underline; }
        .table-foot { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 18px; }
        .dataTables_info { font-size: .56rem; color: var(--muted); }
        .dataTables_paginate { display: flex; gap: 6px; }
        .dataTables_paginate .paginate_button { min-width: 30px; height: 30px; padding: 0 10px; display: inline-grid; place-items: center; border-radius: 7px; background: transparent; font-size: .58rem; font-weight: 600; color: var(--navy); cursor: pointer; user-select: none; }
        .dataTables_paginate .paginate_button:hover { background: #f0f3fa; }
        .dataTables_paginate .paginate_button.current { background: #e1e8f8; }
        .dataTables_paginate .paginate_button.disabled { opacity: .4; cursor: default; }
        @media (max-width: 980px) { .app { grid-template-columns: 1fr; } .sidebar { display: none; } }
        @media (max-width: 640px) { .topbar .title { display: none; } .topbar { justify-content: flex-end; } .content { padding: 20px 16px 32px; } .table-foot { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <a href="{{ $url('beranda') }}" class="brand">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.700 7.100L4 20.500l1.400-4.600A8 8 0 1 1 21 12z"/></svg>
            Dengar.id
        </a>
        <div class="nav-label">Ruang Admin</div>
        <nav class="nav" aria-label="Menu admin">
            <a href="{{ $url('beranda') }}" class=""><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>Beranda</a>
            <a href="{{ $url('siswa') }}" class=""><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.500"/><path d="M2.500 20c0-3.500 2.900-5.500 6.500-5.500s6.500 2 6.500 5.500"/><path d="M16 4.500a3.500 3.500 0 0 1 0 7"/><path d="M18 14.800c2.100.7 3.500 2.500 3.500 5.200"/></svg>Data Siswa</a>
            <a href="{{ $url('konselor') }}" class="is-active" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>Data Konselor</a>
            <a href="{{ $url('kategori') }}" class=""><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.600 13.400l-7.200 7.200a2 2 0 0 1-2.800 0L3 13V3h10l7.600 7.600a2 2 0 0 1 0 2.800z"/><circle cx="7.500" cy="7.500" r="1.200"/></svg>Kategori Cerita</a>
        </nav>
        <div class="safe-card">
            <div class="ico">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.500-3.300 8-8 9-4.700-1-8-4.500-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
            </div>
            <strong>Akses sesuai peran</strong>
            <p>Admin mengelola data akun, bukan membaca isi cerita siswa.</p>
        </div>
        <form method="POST" action="{{ $url('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                Keluar
            </button>
        </form>
    </aside>

    <div class="main">
        <header class="topbar">
            <span class="title">Administrasi sekolah</span>
            <a href="{{ $url('profil') ?? '#' }}" class="profile">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6 8-6s8 2 8 6"/></svg>
                <span><strong>{{ $nama }}</strong><small>{{ $jabatan }}</small></span>
            </a>
        </header>

        <main class="content">
            <div class="page-head">
                <div>
                    <h1 class="page-title">Data Konselor</h1>
                    <p class="page-sub">Kelola akun konselor sekolah.</p>
                </div>
                <div class="head-actions">
                    <button type="button" class="btn btn-light" id="btnImport">Import Excel</button>
                    <a href="{{ $url('export') }}" class="btn btn-light">Export Excel</a>
                    <button type="button" class="btn btn-dark" id="btnTambah">+ Tambah Konselor</button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert-ok" role="status">{{ session('success') }}</div>
            @endif

            <section class="table-card">
                <div class="toolbar">
                    <div class="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.500-3.500"/></svg>
                        <input type="search" id="cari" class="field" placeholder="Cari nama atau NIP..." aria-label="Cari konselor" autocomplete="off">
                    </div>
                </div>

                <div class="table-scroll">
                    <table id="tabelKonselor" class="dataTable">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>

            <dialog id="dlgTambah" class="dlg-modal" aria-labelledby="tambahJudul" style="margin:auto; width:min(92vw,420px); padding:22px; border:0; border-radius:14px; color:var(--text); box-shadow:0 24px 60px rgba(30,40,80,.25);">
                <h3 id="tambahJudul" style="font-size:.9rem; color:var(--navy);">Tambah Konselor</h3>
                <form method="POST" action="{{ $url('simpan') }}" id="formTambah" style="margin-top:16px; display:flex; flex-direction:column; gap:12px;">
                    @csrf
                    <input type="text" name="name" placeholder="Nama" required class="field">
                    <input type="email" name="email" placeholder="Email" required class="field">
                    <input type="password" name="password" placeholder="Password" required class="field">
                    <input type="text" name="nip" placeholder="NIP" class="field">
                    <div style="display:flex; justify-content:flex-end; gap:10px;">
                        <button type="button" class="btn btn-light" id="tambahBatal" style="height:34px;">Batal</button>
                        <button type="submit" class="btn btn-dark" style="height:34px;">Simpan</button>
                    </div>
                </form>
                        </dialog>

            {{-- Dialog Import Excel --}}
            <dialog id="dlgImport" class="dlg-modal" aria-labelledby="importJudul" style="margin:auto; width:min(92vw,440px); padding:22px; border:0; border-radius:14px; color:var(--text); box-shadow:0 24px 60px rgba(30,40,80,.25);">
                <h3 id="importJudul" style="font-size:.9rem; color:var(--navy);">Import Data Konselor</h3>
                <p style="margin-top:4px; font-size:.65rem; color:var(--muted);">Unggah file Excel (.xlsx, .xls, atau .csv) sesuai format kolom.</p>
                <form method="POST" action="{{ $url('import') }}" enctype="multipart/form-data" style="margin-top:16px; display:flex; flex-direction:column; gap:12px;">
                    @csrf
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="field" style="padding:7px 10px;">
                    @error('file')
                        <div style="font-size:.65rem; color:#d6453f;">{{ $message }}</div>
                    @enderror
                    <p style="font-size:.62rem; line-height:1.5; color:var(--muted); background:#f5f7fc; padding:8px 10px; border-radius:8px;">
                        Header kolom: <strong>Nama</strong>, <strong>Email</strong>, <strong>NIP</strong>, dan <strong>Password</strong> (opsional, default: <code>password123</code>). Email atau NIP yang sudah ada akan dilewati.
                    </p>
                    <div style="display:flex; justify-content:flex-end; gap:10px;">
                        <button type="button" class="btn btn-light" id="importBatal" style="height:34px;">Batal</button>
                        <button type="submit" class="btn btn-dark" style="height:34px;">Import Data</button>
                    </div>
                </form>
            </dialog>

            {{-- Dialog Ubah Konselor --}}
            <dialog id="dlgUbah" class="dlg-modal" aria-labelledby="ubahJudul" style="margin:auto; width:min(92vw,480px); padding:22px; border:0; border-radius:14px; color:var(--text); box-shadow:0 24px 60px rgba(30,40,80,.25);">
                <h3 id="ubahJudul" style="font-size:.9rem; color:var(--navy);">Ubah Konselor</h3>
                <form method="POST" action="#" id="formUbah" style="margin-top:16px; display:flex; flex-direction:column; gap:12px;">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" id="u_name" placeholder="Nama" required class="field">
                    <input type="email" name="email" id="u_email" placeholder="Email" required class="field">
                    <input type="password" name="password" id="u_password" placeholder="Password (kosongkan jika tidak diubah)" class="field">
                    <input type="text" name="nip" id="u_nip" placeholder="NIP" class="field">
                    <div style="display:flex; justify-content:flex-end; gap:10px;">
                        <button type="button" class="btn btn-light" id="ubahBatal" style="height:34px;">Batal</button>
                        <button type="submit" class="btn btn-dark" style="height:34px;">Simpan</button>
                    </div>
                </form>
            </dialog>
        </main>
    </div>
</div>

<form id="formHapus" method="POST" action="#" hidden>
    @csrf
    @method('DELETE')
</form>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
(function () {
    var CFG = { dataUrl: @json($url('data')), hapusUrl: @json($url('hapus', '__ID__')) };
    var table = $('#tabelKonselor').DataTable({
        processing: true,
        serverSide: true,
        ajax: CFG.dataUrl,
        columns: [
            { data: 'nama' },
            { data: 'nip' },
            { data: 'id', orderable: false, searchable: false, render: function (id, type, row) {
                if (type !== 'display') return id;
                return '<div class="aksi"><button type="button" class="ubah" data-id="' + id + '" data-nama="' + (row.nama||'') + '" data-email="' + (row.email||'') + '" data-nip="' + (row.nip||'') + '">Ubah</button> <button type="button" class="hapus" data-id="' + id + '" data-nama="' + (row.nama||'') + '">Hapus</button></div>';
            }}
        ],
        order: [],
        pageLength: 10,
        lengthChange: false,
        autoWidth: false,
        dom: 't<"table-foot"ip>',
        pagingType: 'numbers',
        language: { info: 'Menampilkan _END_ dari _TOTAL_ konselor', infoEmpty: 'Menampilkan 0 dari 0 konselor', emptyTable: 'Belum ada data konselor.', zeroRecords: 'Data konselor tidak ditemukan.', processing: 'Memuat...' }
    });

    var timer;
    $('#cari').on('input', function () {
        var val = this.value;
        clearTimeout(timer);
        timer = setTimeout(function () { table.search(val).draw(); }, 350);
    });

    var dlgTambah = document.getElementById('dlgTambah');
    document.getElementById('btnTambah').addEventListener('click', function () {
        if (dlgTambah.showModal) dlgTambah.showModal(); else dlgTambah.setAttribute('open', '');
    });
    document.getElementById('tambahBatal').addEventListener('click', function () {
        if (dlgTambah.close) dlgTambah.close(); else dlgTambah.removeAttribute('open');
    });
    dlgTambah.addEventListener('click', function (e) {
        if (e.target === dlgTambah) { if (dlgTambah.close) dlgTambah.close(); else dlgTambah.removeAttribute('open'); }
    });

    $('#tabelKonselor').on('click', 'button.hapus', function () {
        var id = $(this).data('id');
        var targetUrl = CFG.hapusUrl.replace('__ID__', encodeURIComponent(id));
        if (confirm('Hapus konselor ' + $(this).data('nama') + '?')) {
            if (targetUrl && targetUrl !== '#') {
                $('#formHapus').attr('action', targetUrl).submit();
            }
        }
    });

    // ---------- Pop up Ubah Konselor ----------
    var dlgUbah = document.getElementById('dlgUbah');
    var formUbah = document.getElementById('formUbah');
    $('#tabelKonselor').on('click', 'button.ubah', function () {
        var btn = this;
        document.getElementById('u_name').value = btn.dataset.nama || '';
        document.getElementById('u_email').value = btn.dataset.email || '';
        document.getElementById('u_nip').value = btn.dataset.nip || '';
        document.getElementById('u_password').value = '';
        var url = @json($url('ubah', '__ID__')).replace('__ID__', encodeURIComponent(btn.dataset.id));
        formUbah.setAttribute('action', url);
        if (dlgUbah.showModal) dlgUbah.showModal(); else dlgUbah.setAttribute('open', '');
    });
    document.getElementById('ubahBatal').addEventListener('click', function () {
        if (dlgUbah.close) dlgUbah.close(); else dlgUbah.removeAttribute('open');
    });
    dlgUbah.addEventListener('click', function (e) {
        if (e.target === dlgUbah) { if (dlgUbah.close) dlgUbah.close(); else dlgUbah.removeAttribute('open'); }
    });
    var dlgImport = document.getElementById('dlgImport');
    document.getElementById('btnImport').addEventListener('click', function () {
        if (dlgImport.showModal) dlgImport.showModal(); else dlgImport.setAttribute('open', '');
    });
    document.getElementById('importBatal').addEventListener('click', function () {
        if (dlgImport.close) dlgImport.close(); else dlgImport.removeAttribute('open');
    });
    dlgImport.addEventListener('click', function (e) {
        if (e.target === dlgImport) { if (dlgImport.close) dlgImport.close(); else dlgImport.removeAttribute('open'); }
    });
    @if ($errors->has('file'))
        if (dlgImport.showModal) dlgImport.showModal(); else dlgImport.setAttribute('open', '');
    @endif
})();
</script>
</body>
</html>
