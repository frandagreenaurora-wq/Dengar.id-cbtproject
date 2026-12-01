<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dengar.id — Ruang aman untuk bercerita</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #1d1a2b;
            --muted: #6f6c82;
            --lilac: #8f84d6;
            --lilac-soft: #e7e3f8;
            --line: rgba(130, 120, 175, .10);
            --serif: 'Newsreader', Georgia, 'Times New Roman', serif;
            --sans: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { min-height: 100%; }

        body {
            font-family: var(--sans);
            color: var(--ink);
            background: #f6f4fb;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }

        /* ---------- Page / background ---------- */
        .page {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background:
                radial-gradient(900px 520px at 12% 0%, rgba(214, 206, 247, .75), transparent 60%),
                radial-gradient(800px 520px at 100% 100%, rgba(248, 226, 214, .75), transparent 60%),
                linear-gradient(180deg, #faf9fe 0%, #f4f1f8 100%);
        }

        .page::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(to right, var(--line) 1px, transparent 1px),
                linear-gradient(to bottom, var(--line) 1px, transparent 1px);
            background-size: 44px 44px;
            -webkit-mask-image: radial-gradient(ellipse at 50% 35%, #000 20%, transparent 85%);
                    mask-image: radial-gradient(ellipse at 50% 35%, #000 20%, transparent 85%);
            pointer-events: none;
        }

        /* ---------- Navbar ---------- */
        .nav {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px clamp(20px, 3.4vw, 48px);
        }

        .brand {
            font-family: var(--serif);
            font-weight: 600;
            font-size: 1.35rem;
            letter-spacing: -.01em;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: var(--sans);
            font-size: .8rem;
            font-weight: 600;
            padding: 11px 22px;
            border-radius: 999px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .btn:focus-visible { outline: 2px solid var(--lilac); outline-offset: 3px; }
        .btn:hover { transform: translateY(-1px); }

        .btn-dark {
            background: var(--ink);
            color: #fff;
            box-shadow: 0 6px 16px rgba(29, 26, 43, .22);
        }

        .btn-light {
            background: #fff;
            color: var(--ink);
            border-color: rgba(29, 26, 43, .08);
            box-shadow: 0 4px 12px rgba(29, 26, 43, .06);
        }

        /* ---------- Hero ---------- */
        .hero {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: clamp(48px, 8vh, 96px) 20px 0;
        }

        .hero h1 {
            font-family: var(--serif);
            font-weight: 600;
            font-size: clamp(2.2rem, 5.6vw, 3.4rem);
            line-height: 1.12;
            letter-spacing: -.02em;
            max-width: 15ch;
            text-wrap: balance;
        }

        .hero p {
            margin-top: 22px;
            max-width: 46ch;
            font-size: .82rem;
            line-height: 1.7;
            color: var(--muted);
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        /* floating decorations */
        .float {
            position: absolute;
            border-radius: 50%;
            display: grid;
            place-items: center;
        }

        .float-yellow {
            left: clamp(20px, 15.5%, 200px);
            top: clamp(190px, 30vh, 270px);
            width: 28px;
            height: 28px;
            background: #f7d33d;
            color: #fff;
            box-shadow: 0 0 0 7px rgba(247, 211, 61, .22);
        }

        .float-white {
            right: clamp(20px, 15.5%, 200px);
            top: clamp(90px, 14vh, 130px);
            width: 28px;
            height: 28px;
            background: #fff;
            color: #8f84d6;
            box-shadow: 0 0 0 7px rgba(255, 255, 255, .6), 0 6px 14px rgba(29, 26, 43, .08);
        }

        .float svg { width: 13px; height: 13px; }

        /* ---------- Cards ---------- */
        .stage {
            position: relative;
            width: min(100%, 620px);
            height: 250px;
            margin-top: auto;
            padding-top: 56px;
        }

        .mascot {
            position: absolute;
            left: 22%;
            top: 4px;
            width: 66px;
            height: 70px;
            background: #9a8ee0;
            border-radius: 50% 50% 46% 46% / 62% 62% 38% 38%;
            z-index: 1;
        }

        .mascot::before,
        .mascot::after {
            content: "";
            position: absolute;
            top: 26px;
            width: 9px;
            height: 11px;
            background: #fff;
            border-radius: 50%;
            border-bottom: 3px solid #2a2540;
        }
        .mascot::before { left: 18px; }
        .mascot::after  { right: 18px; }

        .card {
            position: absolute;
            width: clamp(190px, 38%, 235px);
            padding: 22px 18px 16px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid rgba(29, 26, 43, .05);
            box-shadow: 0 18px 40px rgba(60, 50, 110, .14);
            text-align: center;
        }

        .card .icon {
            width: 30px;
            height: 30px;
            margin: 0 auto 12px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--lilac-soft);
            color: #5b5090;
        }

        .card .icon svg { width: 14px; height: 14px; }

        .card h3 {
            font-family: var(--serif);
            font-weight: 600;
            font-size: .98rem;
            line-height: 1.3;
            color: #231f45;
        }

        .card small {
            display: block;
            margin-top: 12px;
            font-size: .58rem;
            color: #8b88a0;
        }

        .card-left {
            left: 0;
            top: 100px;
            transform: rotate(-4deg);
            z-index: 2;
        }

        .card-right {
            right: 0;
            top: 92px;
            transform: rotate(4deg);
            z-index: 2;
        }

        .card-center {
            left: 50%;
            top: 62px;
            transform: translateX(-50%);
            z-index: 3;
            padding: 22px 20px 16px;
            background: linear-gradient(180deg, #f1eefb 0%, #fbfaff 100%);
            box-shadow: 0 24px 50px rgba(60, 50, 110, .2);
        }

        .card-center .icon {
            background: #ddd7f6;
            color: #4a3f8a;
        }

        .card-center h3 { color: #1f1a47; }

        @media (max-width: 560px) {
            .actions { flex-direction: column; width: 100%; max-width: 220px; }
            .stage { height: 270px; }
            .card { width: 62%; }
            .card-left  { left: -14%; }
            .card-right { right: -14%; }
            .mascot { left: 12%; }
            .float-yellow, .float-white { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .btn { transition: none; }
        }
    </style>
</head>
<body>
    <div class="page">

        
        <header class="nav">
            <a href="<?php echo e(url('/')); ?>" class="brand">Dengar.id</a>
            <a href="<?php echo e(url('/login')); ?>" class="btn btn-dark">Login</a>
        </header>

        
        <main class="hero">
            <span class="float float-yellow" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
            <span class="float float-white" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-7.5-4.6-9.6-9.3C.9 8.3 2.7 4.5 6.4 4.5c2.1 0 3.9 1.2 5.6 3.3 1.7-2.1 3.5-3.3 5.6-3.3 3.7 0 5.5 3.8 4 7.2C19.500 16.400 12 21 12 21z"/></svg>
            </span>

            <h1>Pikiranmu berhak mendapat ruang yang aman</h1>

            <p>
                Ceritakan masalah akademik, pertemanan, atau pribadimu secara anonim
                bersama Guru BK SMK Wikrama — tenang, aman, dan tanpa penghakiman.
            </p>

            <div class="actions">
                <a href="<?php echo e(url('/login')); ?>" class="btn btn-dark">Tulis Cerita</a>
                <a href="#cara-kerja" class="btn btn-light">Cara Kerja</a>
            </div>

            
            <div class="stage" id="cara-kerja">
                <div class="mascot" aria-hidden="true"></div>

                <article class="card card-left">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
                    </div>
                    <h3>Bagaimana cara mengatasi rasa tertinggal di pelajaran produktif?</h3>
                    <small>Anonim • Akademik</small>
                </article>

                <article class="card card-center">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.500-3.300 8-8 9-4.700-1-8-4.500-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
                    </div>
                    <h3>Apakah wajar merasa cemas berlebihan menjelang persiapan PKL?</h3>
                    <small>Ditanggapi Guru BK • Privasi Terjaga</small>
                </article>

                <article class="card card-right">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
                    </div>
                    <h3>Cara berdamai dengan tekanan ekspektasi di lingkungan pertemanan?</h3>
                    <small>Anonim • Pribadi</small>
                </article>
            </div>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\dengar-id\resources\views\landingpage.blade.php ENDPATH**/ ?>