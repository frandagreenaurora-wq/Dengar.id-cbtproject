<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dengar.id — Ruang aman untuk bercerita</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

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

        html {
            scroll-behavior: smooth;
            min-height: 100%;
        }

        body {
            min-height: 100%;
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
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            background:
                radial-gradient(900px 520px at 12% 0%, rgba(214, 206, 247, .75), transparent 60%),
                radial-gradient(800px 520px at 100% 35%, rgba(248, 226, 214, .65), transparent 60%),
                radial-gradient(850px 520px at 15% 85%, rgba(214, 206, 247, .55), transparent 60%),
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
            -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, .9) 0%, rgba(0, 0, 0, .55) 75%, transparent 100%);
                    mask-image: linear-gradient(180deg, rgba(0, 0, 0, .9) 0%, rgba(0, 0, 0, .55) 75%, transparent 100%);
            pointer-events: none;
        }

        /* ---------- Navbar ---------- */
        .nav {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px clamp(20px, 3.4vw, 48px);
            background: rgba(250, 249, 254, .78);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(130, 120, 175, .08);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--serif);
            font-weight: 600;
            font-size: 1.35rem;
            letter-spacing: -.01em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-link {
            font-size: .8rem;
            font-weight: 500;
            color: var(--muted);
            transition: color .15s ease;
        }

        .nav-link:hover { color: var(--ink); }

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
            min-height: calc(100vh - 76px);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: clamp(36px, 6vh, 72px) 20px 0;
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
            max-width: 48ch;
            font-size: .84rem;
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
            top: clamp(180px, 28vh, 250px);
            width: 28px;
            height: 28px;
            background: #f7d33d;
            color: #fff;
            box-shadow: 0 0 0 7px rgba(247, 211, 61, .22);
        }

        .float-white {
            right: clamp(20px, 15.5%, 200px);
            top: clamp(80px, 12vh, 120px);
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

        /* ---------- Scrollable Sections (Seragam dengan tema) ---------- */
        .section {
            position: relative;
            z-index: 2;
            width: min(100%, 1080px);
            margin: 0 auto;
            padding: clamp(64px, 9vh, 100px) 24px;
            scroll-margin-top: 76px;
        }

        .section-head {
            text-align: center;
            max-width: 620px;
            margin: 0 auto 44px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--lilac-soft);
            color: #52468f;
            font-size: .72rem;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .section-head h2 {
            font-family: var(--serif);
            font-weight: 600;
            font-size: clamp(1.75rem, 3.6vw, 2.45rem);
            line-height: 1.18;
            color: var(--ink);
        }

        .section-head p {
            margin-top: 12px;
            font-size: .86rem;
            line-height: 1.7;
            color: var(--muted);
        }

        /* Tentang Kami */
        .about-story {
            max-width: 720px;
            margin: 0 auto 36px;
            text-align: center;
        }

        .about-story h3 {
            font-family: var(--serif);
            font-size: 1.3rem;
            color: var(--ink);
            margin-bottom: 12px;
        }

        .about-story p {
            font-size: .84rem;
            line-height: 1.75;
            color: var(--muted);
        }

        .about-story p + p { margin-top: 12px; }

        .about-perks {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .perk-card {
            background: rgba(255, 255, 255, .9);
            border: 1px solid rgba(29, 26, 43, .06);
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 10px 24px rgba(60, 50, 110, .06);
        }

        .perk-card .step-ico { margin-bottom: 10px; }

        .perk-card h4 {
            font-family: var(--serif);
            font-size: 1rem;
            color: var(--ink);
            margin-bottom: 6px;
        }

        .perk-card p {
            font-size: .75rem;
            line-height: 1.6;
            color: var(--muted);
        }

        /* Cara Kerja Grid + Ilustrasi Psikologi */
        .how-wrap {
            display: grid;
            grid-template-columns: 1fr 1.35fr;
            gap: 32px;
            align-items: center;
        }

        .psych-plain {
            text-align: center;
            padding: 8px 12px;
        }

        .psych-plain img {
            width: 100%;
            max-width: 300px;
            height: auto;
            margin: 0 auto;
            display: block;
            mix-blend-mode: multiply;
        }

        .psych-plain h3 {
            margin-top: 14px;
            font-family: var(--serif);
            font-size: 1.15rem;
            color: var(--ink);
        }

        .psych-plain p {
            margin-top: 8px;
            font-size: .78rem;
            line-height: 1.65;
            color: var(--muted);
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .step-card {
            background: rgba(255, 255, 255, .92);
            border: 1px solid rgba(29, 26, 43, .06);
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 12px 28px rgba(60, 50, 110, .07);
        }

        .step-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .step-ico {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: var(--lilac-soft);
            color: #4f4391;
        }

        .step-num {
            font-size: .72rem;
            font-weight: 700;
            color: var(--lilac);
        }

        .step-card h3 {
            font-family: var(--serif);
            font-size: 1.05rem;
            color: var(--ink);
            margin-bottom: 6px;
        }

        .step-card p {
            font-size: .76rem;
            line-height: 1.65;
            color: var(--muted);
        }

        /* Testimoni Siswa */
        .testi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .testi-card {
            background: rgba(255, 255, 255, .92);
            border: 1px solid rgba(29, 26, 43, .06);
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 12px 30px rgba(60, 50, 110, .08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
        }

        .stars {
            color: #e6b800;
            font-size: .85rem;
            letter-spacing: 2px;
        }

        .testi-quote {
            font-size: .8rem;
            line-height: 1.7;
            color: var(--ink);
        }

        .testi-author {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid rgba(130, 120, 175, .12);
            font-size: .72rem;
            color: var(--muted);
        }

        .testi-author strong {
            color: var(--ink);
            font-weight: 600;
        }

        .testi-empty {
            text-align: center;
            padding: 36px 20px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .75);
            border: 1px dashed rgba(130, 120, 175, .28);
            font-size: .82rem;
            color: var(--muted);
        }

        .footer {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 28px 20px 36px;
            font-size: .75rem;
            color: var(--muted);
            border-top: 1px solid rgba(130, 120, 175, .10);
        }

        @media (max-width: 860px) {
            .about-perks { grid-template-columns: repeat(2, 1fr); }
            .how-wrap { grid-template-columns: 1fr; }
            .testi-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 560px) {
            .nav-links .nav-link { display: none; }
            .actions { flex-direction: column; width: 100%; max-width: 220px; }
            .stage { height: 270px; }
            .card { width: 62%; }
            .card-left  { left: -14%; }
            .card-right { right: -14%; }
            .mascot { left: 12%; }
            .float-yellow, .float-white { display: none; }
            .about-perks { grid-template-columns: 1fr; }
            .steps-grid { grid-template-columns: 1fr; }
            .testi-grid { grid-template-columns: 1fr; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .btn { transition: none; }
        }
    </style>
</head>
<body>
    <div class="page">

        
        <header class="nav">
            <a href="<?php echo e(url('/')); ?>" class="brand">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6f60c4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7.5-4.6-9.6-9.3C.9 8.3 2.7 4.5 6.4 4.5c2.1 0 3.9 1.2 5.6 3.3 1.7-2.1 3.5-3.3 5.6-3.3 3.7 0 5.5 3.8 4 7.2C19.5 16.4 12 21 12 21z"/></svg>
                Dengar.id
            </a>
            <div class="nav-links">
                <a href="#tentang-kami" class="nav-link">Tentang Kami</a>
                <a href="#cara-kerja" class="nav-link">Cara Kerja</a>
                <a href="#testimoni" class="nav-link">Tanggapan Siswa</a>
                <a href="<?php echo e(url('/login')); ?>" class="btn btn-dark">Login</a>
            </div>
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

            
            <div class="stage">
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

        
        <section class="section" id="tentang-kami" aria-labelledby="tentang-kami-title">
            <div class="section-head">
                <span class="eyebrow">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                    Tentang Kami
                </span>
                <h2 id="tentang-kami-title">Jembatan aman antara siswa dan Guru BK</h2>
                <p>
                    Dengar.id hadir untuk membantu siswa berani bersuara, menjaga kesehatan mental, dan mendapatkan pendampingan konseling yang tepat di sekolah.
                </p>
            </div>

            <div class="about-story">
                <h3>Latar Belakang Dengar.id</h3>
                <p>
                    Banyak siswa memendam masalah akademik, pertemanan, maupun pribadi karena merasa canggung atau khawatir identitasnya langsung diketahui saat ingin datang ke Ruang BK.
                </p>
                <p>
                    <strong>Dengar.id</strong> menjembatani hal tersebut dengan menghadirkan layanan bercerita secara <strong>anonim</strong>. Identitas siswa tetap terlindungi sampai siswa sendiri memberikan persetujuan untuk melanjutkan ke sesi konseling tatap muka bersama Guru BK.
                </p>
            </div>

            <div class="about-perks">
                <article class="perk-card">
                    <span class="step-ico" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.3 8-8 9-4.7-1-8-4.5-8-9V6l8-3z"/></svg>
                    </span>
                    <h4>Privasi Terjaga</h4>
                    <p>Cerita dikirim anonim secara bawaan dan identitas hanya terbuka atas izin siswa.</p>
                </article>

                <article class="perk-card">
                    <span class="step-ico" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </span>
                    <h4>Konseling Langsung</h4>
                    <p>Pendampingan dilakukan secara tatap muka bersama Guru BK agar lebih empatik.</p>
                </article>

                <article class="perk-card">
                    <span class="step-ico" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 5-6"/></svg>
                    </span>
                    <h4>Pantau Perkembangan</h4>
                    <p>Hasil konseling dan status perkembangan tercatat rapi dan dapat dilihat di web.</p>
                </article>

                <article class="perk-card">
                    <span class="step-ico" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
                    </span>
                    <h4>Notifikasi Terstruktur</h4>
                    <p>Setiap permintaan follow-up, jadwal, dan hasil konseling langsung terinformasikan.</p>
                </article>
            </div>
        </section>

        
        <section class="section" id="cara-kerja" aria-labelledby="cara-kerja-title">
            <div class="section-head">
                <span class="eyebrow">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 4.44-2.54Z"/><path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24 2.5 2.5 0 0 0-4.44-2.54Z"/></svg>
                    Cara Kerja Dengar.id
                </span>
                <h2 id="cara-kerja-title">Dari cerita anonim hingga pantau perkembanganmu</h2>
                <p>
                    Sesi konseling dilakukan secara <strong>langsung (tatap muka) di Ruang BK</strong> agar pendampingan lebih hangat, lalu seluruh catatan perkembanganmu dapat dipantau langsung melalui web.
                </p>
            </div>

            <div class="how-wrap">
                <aside class="psych-plain">
                    <img src="<?php echo e(asset('images/psychology-mind.jpg')); ?>" alt="Ilustrasi kesehatan mental dan pikiran yang bertumbuh">
                    <h3>Pulihkan &amp; tumbuhkan pikiranmu</h3>
                    <p>
                        Berbagi cerita membantu meringankan beban pikiran. Bersama Guru BK, setiap langkah kecil menuju kondisi yang lebih baik dicatat dan didampingi.
                    </p>
                </aside>

                <div class="steps-grid">
                    <article class="step-card">
                        <div class="step-top">
                            <span class="step-ico" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                            </span>
                            <span class="step-num">01</span>
                        </div>
                        <h3>Tulis Cerita Anonim</h3>
                        <p>Kirim keluhan atau ceritamu secara anonim. Identitasmu terlindungi dan tidak langsung terlihat oleh konselor.</p>
                    </article>

                    <article class="step-card">
                        <div class="step-top">
                            <span class="step-ico" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.3 8-8 9-4.7-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
                            </span>
                            <span class="step-num">02</span>
                        </div>
                        <h3>Persetujuan Identitas</h3>
                        <p>Jika perlu tindak lanjut, konselor mengirim notifikasi permintaan izin. Identitas hanya terbuka jika kamu menyetujuinya.</p>
                    </article>

                    <article class="step-card">
                        <div class="step-top">
                            <span class="step-ico" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>
                            </span>
                            <span class="step-num">03</span>
                        </div>
                        <h3>Konseling Tatap Muka</h3>
                        <p>Konselor menetapkan jadwal pertemuan, lalu sesi konseling dilakukan secara langsung di Ruang BK bersama Guru BK.</p>
                    </article>

                    <article class="step-card">
                        <div class="step-top">
                            <span class="step-ico" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 5-6"/></svg>
                            </span>
                            <span class="step-num">04</span>
                        </div>
                        <h3>Pantau Perkembangan</h3>
                        <p>Setelah sesi langsung selesai, hasil dan status perkembanganmu dicatat oleh Guru BK dan bisa kamu pantau lewat web.</p>
                    </article>
                </div>
            </div>
        </section>

        
        <section class="section" id="testimoni" aria-labelledby="testimoni-title">
            <div class="section-head">
                <span class="eyebrow">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    Tanggapan Siswa
                </span>
                <h2 id="testimoni-title">Cerita mereka yang telah terbantu</h2>
                <p>
                    Testimoni berikut ditulis langsung oleh siswa yang telah menjalani sesi konseling tatap muka dan memiliki catatan perkembangan.
                </p>
            </div>

            <?php if(($testimonials ?? collect())->isNotEmpty()): ?>
                <div class="testi-grid">
                    <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="testi-card">
                            <div>
                                <div class="stars" aria-label="Rating <?php echo e($item->rating); ?> dari 5">
                                    <?php echo e(str_repeat('★', $item->rating)); ?><?php echo e(str_repeat('☆', max(0, 5 - $item->rating))); ?>

                                </div>
                                <p class="testi-quote" style="margin-top:10px;">"<?php echo e($item->content); ?>"</p>
                            </div>
                            <div class="testi-author">
                                <strong><?php echo e($item->display_name); ?></strong>
                                <span><?php echo e($item->created_at?->format('d M Y')); ?></span>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="testi-empty">
                    Belum ada tanggapan siswa yang ditampilkan saat ini.
                </div>
            <?php endif; ?>
        </section>

        <footer class="footer">
            Dengar.id — Layanan Bimbingan Konseling Sekolah
        </footer>
    </div>
</body>
</html>
<?php /**PATH C:\dengar-id\resources\views/landingpage.blade.php ENDPATH**/ ?>