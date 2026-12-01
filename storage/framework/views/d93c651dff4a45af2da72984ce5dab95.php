<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Tulis Cerita — Dengar.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    
    <?php
        $routeNames = [
            'beranda'    => 'user.dashboard',            // halaman beranda siswa
            'tulis'      => 'student.stories.create',    // halaman ini (GET)
            'kirim'      => 'student.stories.store',     // simpan cerita (POST)
            'notifikasi' => 'student.notifications.index',// halaman notifikasi
            'profil'     => 'student.profile',           // profil & perkembangan
            'logout'     => 'logout',                    // route logout (method POST)
        ];

        $url = function (string $key, $param = null) use ($routeNames) {
            $name = $routeNames[$key] ?? null;
            if (!$name || !\Illuminate\Support\Facades\Route::has($name)) {
                return '#';
            }
            return $param !== null ? route($name, $param) : route($name);
        };

        // Data (kirim dari controller; nilai di bawah hanyalah cadangan/contoh)
        $active = $active ?? 'tulis';
        $nama   = $nama ?? (auth()->user()->name ?? 'Nadia Putri');
        $kelas  = $kelas ?? 'Siswa • PPLG XI-2';
        $maxChar = 3000;

        $kategori = $kategori ?? [
            'akademik'   => 'Akademik',
            'pertemanan' => 'Pertemanan',
            'pribadi'    => 'Pribadi',
            'keluarga'   => 'Keluarga',
            'pkl'        => 'PKL / Persiapan Kerja',
            'lainnya'    => 'Lainnya',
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

        /* ---------- Form card ---------- */
        .form-card {
            margin-top: 22px;
            padding: 24px 24px 26px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid #e6ebf5;
            box-shadow: 0 1px 2px rgba(47, 61, 94, .04), 0 8px 22px rgba(47, 61, 94, .04);
        }

        .form-card h2 { font-size: .95rem; font-weight: 700; color: var(--navy); }
        .form-card .hint { margin-top: 8px; font-size: .64rem; color: var(--muted); }

        .alert-ok {
            margin-top: 16px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #e4f3ea;
            font-size: .64rem;
            color: #25613f;
        }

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
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .control::placeholder { color: #7d89a3; }

        .control:focus {
            border-color: #8fa3d6;
            box-shadow: 0 0 0 3px rgba(143, 163, 214, .25);
        }

        .control.is-invalid { border-color: var(--danger); }

        input.control { height: 38px; padding: 0 14px; }

        .select-wrap { position: relative; }

        select.control {
            height: 38px;
            padding: 0 40px 0 14px;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
        }

        select.control.is-empty { color: #7d89a3; }

        .select-wrap svg {
            position: absolute;
            right: 16px;
            top: 50%;
            width: 12px;
            height: 12px;
            transform: translateY(-50%);
            color: var(--navy);
            pointer-events: none;
        }

        textarea.control {
            height: 116px;
            padding: 12px 14px;
            resize: vertical;
            line-height: 1.6;
        }

        .counter { margin-top: 8px; font-size: .55rem; color: var(--muted); }

        .err { margin-top: 6px; font-size: .56rem; color: var(--danger); }

        .actions { margin-top: 22px; display: flex; justify-content: flex-end; }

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
        .btn-dark:focus-visible { outline: 2px solid #8fa3d6; outline-offset: 3px; }

        /* Responsive */
        @media (max-width: 980px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { display: none; }
        }

        @media (max-width: 640px) {
            .topbar .title { display: none; }
            .content { padding: 20px 16px 32px; }
            .form-card { padding: 20px 16px 22px; }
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
            <h1 class="page-title">Tulis Cerita</h1>
            <p class="page-sub">Mulai dari apa yang sedang kamu rasakan.</p>

            <section class="form-card">
                <h2>Ceritakan dengan nyaman</h2>
                <p class="hint">Tidak perlu mencantumkan nama atau identitasmu.</p>

                <?php if(session('success')): ?>
                    <div class="alert-ok" role="status"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e($url('kirim')); ?>" id="formCerita" novalidate>
                    <?php echo csrf_field(); ?>

                    <div class="field">
                        <label for="story_category_id">Kategori Cerita</label>
                        <div class="select-wrap">
                            <select id="story_category_id" name="story_category_id"
                                    class="control <?php echo e(old('story_category_id') ? '' : 'is-empty'); ?> <?php $__errorArgs = ['story_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    required>
                                <option value="" disabled <?php echo e(old('story_category_id') ? '' : 'selected'); ?>>Pilih kategori ceritamu</option>
                                <?php $__currentLoopData = ($categories ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>" <?php echo e((string) old('story_category_id') === (string) $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                        </div>
                        <?php $__errorArgs = ['story_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="field">
                        <label for="title">Judul</label>
                        <input type="text" id="title" name="title"
                               class="control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('title')); ?>"
                               placeholder="Beri judul untuk ceritamu" maxlength="120" required>
                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="field">
                        <label for="content">Isi Cerita</label>
                        <textarea id="content" name="content"
                                  class="control <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                  placeholder="Tuliskan apa yang sedang kamu rasakan di sini..."
                                  maxlength="<?php echo e($maxChar); ?>" required><?php echo e(old('content')); ?></textarea>
                        <div class="counter" id="counter" aria-live="polite">
                            <span id="count"><?php echo e(mb_strlen(old('content', ''))); ?></span> / <?php echo e(number_format($maxChar, 0, ',', '.')); ?> karakter
                        </div>
                        <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    

                    <div class="actions">
                        <button type="submit" class="btn-dark">Kirim Cerita</button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</div>

<script>
    (function () {
        var isi = document.getElementById('isi');
        var count = document.getElementById('count');
        var select = document.getElementById('kategori');

        if (isi && count) {
            isi.addEventListener('input', function () {
                count.textContent = isi.value.length;
            });
        }

        if (select) {
            select.addEventListener('change', function () {
                select.classList.toggle('is-empty', !select.value);
            });
        }
    })();
</script>
</body>
</html>
<?php /**PATH C:\dengar-id\resources\views\student\stories\create.blade.php ENDPATH**/ ?>