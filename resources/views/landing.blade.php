<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ApriArga – Layanan Pengaduan Masyarakat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --blue:       #2563EB;
            --blue-dark:  #1D4ED8;
            --blue-light: #EFF6FF;
            --blue-mid:   #BFDBFE;
            --ink:        #0F172A;
            --muted:      #64748B;
            --subtle:     #94A3B8;
            --border:     #E2E8F0;
            --surface:    #F8FAFD;
            --white:      #FFFFFF;
            --amber:      #F59E0B;
            --green:      #10B981;
            --r-sm: 8px; --r-md: 14px; --r-lg: 20px; --r-xl: 28px;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Sora', sans-serif; background: var(--white); color: var(--ink); overflow-x: hidden; line-height: 1.6; }

        /* NAVBAR */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 999;
            height: 66px; display: flex; align-items: center; justify-content: space-between;
            padding: 0 clamp(1.5rem,5vw,4rem);
            background: rgba(255,255,255,0.9); backdrop-filter: blur(20px) saturate(160%);
            border-bottom: 1px solid rgba(226,232,240,.7);
            transition: box-shadow .3s;
        }
        nav.scrolled { box-shadow: 0 2px 20px rgba(15,23,42,.06); }
        .nav-logo { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.1rem; color: var(--blue); text-decoration: none; letter-spacing: -.4px; }
        .logo-icon { width: 36px; height: 36px; border-radius: 10px; background: var(--blue); display: flex; align-items: center; justify-content: center; }
        .logo-icon svg { width: 20px; height: 20px; }
        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a { font-size: .875rem; font-weight: 500; color: var(--muted); text-decoration: none; transition: color .2s; }
        .nav-links a:hover { color: var(--blue); }
        .nav-actions { display: flex; gap: .6rem; align-items: center; }
        .btn-ghost { padding: .5rem 1.1rem; border-radius: var(--r-sm); border: 1.5px solid var(--border); color: var(--ink); font-weight: 600; font-size: .84rem; text-decoration: none; background: transparent; cursor: pointer; font-family: inherit; transition: border-color .2s, background .2s; }
        .btn-ghost:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-light); }
        .btn-blue { padding: .5rem 1.2rem; border-radius: var(--r-sm); background: var(--blue); color: var(--white); font-weight: 700; font-size: .84rem; text-decoration: none; border: none; cursor: pointer; font-family: inherit; box-shadow: 0 2px 10px rgba(37,99,235,.3); transition: background .2s, transform .15s; }
        .btn-blue:hover { background: var(--blue-dark); transform: translateY(-1px); }
        .hamburger { display: none; background: none; border: none; cursor: pointer; padding: 4px; }
        .hamburger span { display: block; width: 22px; height: 2px; background: var(--ink); border-radius: 2px; margin: 5px 0; }

        /* HERO */
        .hero { min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 120px clamp(1.5rem,6vw,5rem) 80px; position: relative; overflow: hidden; }
        .hero-bg { position: absolute; inset: 0; background: radial-gradient(ellipse 80% 60% at 50% -10%, rgba(37,99,235,.1) 0%, transparent 70%), radial-gradient(ellipse 50% 40% at 80% 90%, rgba(124,58,237,.07) 0%, transparent 60%), #F8FAFD; z-index: 0; }
        .hero-bg::after { content: ''; position: absolute; inset: 0; background-image: radial-gradient(circle, rgba(37,99,235,.12) 1px, transparent 1px); background-size: 28px 28px; mask-image: radial-gradient(ellipse 70% 70% at center, black 20%, transparent 80%); }
        .hero-content { position: relative; z-index: 1; max-width: 780px; }
        .hero-pill { display: inline-flex; align-items: center; gap: 7px; padding: .4rem 1rem; border-radius: 100px; background: var(--white); border: 1px solid var(--blue-mid); font-size: .78rem; font-weight: 600; color: var(--blue); margin-bottom: 2rem; animation: fadeUp .5s ease both; }
        .hero-pill .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--blue); animation: blink 2s ease infinite; }
        @keyframes blink { 0%,100%{opacity:1}50%{opacity:.3} }
        .hero h1 { font-size: clamp(2.4rem,5.5vw,4.2rem); font-weight: 800; line-height: 1.1; letter-spacing: -.05em; color: var(--ink); animation: fadeUp .6s .05s ease both; }
        .hero h1 .highlight { color: var(--blue); position: relative; display: inline-block; }
        .hero h1 .highlight::after { content: ''; position: absolute; left: 0; bottom: 4px; right: 0; height: 4px; border-radius: 4px; background: var(--blue-mid); z-index: -1; }
        .hero-sub { margin: 1.4rem auto 0; max-width: 500px; font-size: 1.05rem; color: var(--muted); line-height: 1.75; animation: fadeUp .6s .12s ease both; }
        .hero-cta { margin-top: 2.5rem; display: flex; gap: .9rem; flex-wrap: wrap; justify-content: center; animation: fadeUp .6s .2s ease both; }
        .btn-hero { padding: .85rem 2rem; border-radius: var(--r-md); background: var(--blue); color: var(--white); font-weight: 700; font-size: .97rem; text-decoration: none; border: none; cursor: pointer; font-family: inherit; box-shadow: 0 6px 28px rgba(37,99,235,.35); transition: transform .2s, box-shadow .2s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-hero:hover { transform: translateY(-2px); box-shadow: 0 10px 36px rgba(37,99,235,.4); }
        .btn-hero svg { width: 17px; height: 17px; }
        .btn-hero-sec { padding: .85rem 2rem; border-radius: var(--r-md); background: var(--white); color: var(--ink); font-weight: 600; font-size: .97rem; text-decoration: none; border: 1.5px solid var(--border); cursor: pointer; transition: border-color .2s, background .2s; }
        .btn-hero-sec:hover { border-color: var(--blue); background: var(--blue-light); color: var(--blue); }
        .hero-trust { margin-top: 3rem; display: flex; align-items: center; gap: 1.5rem; justify-content: center; flex-wrap: wrap; animation: fadeUp .6s .28s ease both; }
        .trust-item { display: flex; align-items: center; gap: 6px; font-size: .8rem; color: var(--muted); font-weight: 500; }
        .trust-icon { width: 16px; height: 16px; color: var(--green); flex-shrink: 0; }
        .trust-sep { width: 1px; height: 18px; background: var(--border); }
        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }

        /* STATS */
        .stats { background: var(--white); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); display: grid; grid-template-columns: repeat(4,1fr); }
        .stat-item { padding: 2.5rem 1.5rem; text-align: center; border-right: 1px solid var(--border); transition: background .2s; }
        .stat-item:last-child { border-right: none; }
        .stat-item:hover { background: var(--blue-light); }
        .stat-number { font-size: 2.4rem; font-weight: 800; color: var(--blue); letter-spacing: -.04em; line-height: 1; display: block; }
        .stat-label { margin-top: .4rem; font-size: .82rem; color: var(--muted); font-weight: 500; display: block; }

        /* SECTION COMMONS */
        .section-eyebrow { font-size: .72rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--blue); }
        .section-title { font-size: clamp(1.9rem,3.5vw,2.8rem); font-weight: 800; letter-spacing: -.04em; line-height: 1.18; color: var(--ink); margin-top: .5rem; }
        .section-sub { margin-top: .75rem; font-size: 1rem; color: var(--muted); line-height: 1.75; }
        .section-header { text-align: center; margin-bottom: 3.5rem; }
        .section-header .section-sub { max-width: 500px; margin: .75rem auto 0; }

        /* FEATURES */
        .features { padding: 7rem clamp(1.5rem,5vw,5rem); background: var(--surface); }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(260px,1fr)); gap: 1.25rem; max-width: 1080px; margin: 0 auto; }
        .feat-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 1.75rem; transition: transform .25s, box-shadow .25s, border-color .25s; }
        .feat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(37,99,235,.09); border-color: var(--blue-mid); }
        .feat-icon { width: 46px; height: 46px; border-radius: 12px; background: var(--blue-light); display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem; }
        .feat-icon svg { width: 22px; height: 22px; stroke: var(--blue); }
        .feat-card h3 { font-size: 1rem; font-weight: 700; margin-bottom: .45rem; }
        .feat-card p { font-size: .875rem; color: var(--muted); line-height: 1.68; }

        /* HOW IT WORKS */
        .how { padding: 7rem clamp(1.5rem,5vw,5rem); background: var(--white); }
        .how-grid { max-width: 1080px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: center; }
        .steps { display: flex; flex-direction: column; gap: 0; margin-top: 2.5rem; }
        .step { display: flex; gap: 1.25rem; padding: 1.5rem 0; border-bottom: 1px solid var(--border); }
        .step:last-child { border-bottom: none; }
        .step-num { flex-shrink: 0; width: 38px; height: 38px; border-radius: 50%; background: var(--blue); color: var(--white); font-weight: 800; font-size: .85rem; display: flex; align-items: center; justify-content: center; }
        .step-body h4 { font-size: .97rem; font-weight: 700; margin-bottom: .3rem; }
        .step-body p { font-size: .875rem; color: var(--muted); line-height: 1.65; }
        .mock-wrap { background: linear-gradient(145deg,#EFF6FF,#EDE9FE); border-radius: var(--r-xl); padding: 1.75rem; border: 1px solid var(--blue-mid); }
        .mock-card { background: var(--white); border-radius: var(--r-lg); padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; border: 1px solid var(--border); }
        .mock-row { display: flex; justify-content: space-between; align-items: center; }
        .mock-id { font-size: .82rem; font-weight: 700; color: var(--ink); }
        .badge { font-size: .7rem; font-weight: 700; padding: .25rem .7rem; border-radius: 100px; letter-spacing: .03em; }
        .badge-amber { background: #FEF3C7; color: #92400E; }
        .mock-divider { height: 1px; background: var(--border); }
        .mock-field { display: flex; flex-direction: column; gap: 3px; }
        .mock-lbl { font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--subtle); }
        .mock-val { font-size: .875rem; color: var(--ink); font-weight: 500; }
        .progress-track { height: 5px; background: var(--border); border-radius: 5px; overflow: hidden; margin-top: 4px; }
        .progress-fill { height: 100%; background: var(--blue); border-radius: 5px; width: 65%; }
        .progress-hint { font-size: .72rem; color: var(--subtle); margin-top: 3px; }

        /* TESTIMONIALS */
        .testi { padding: 7rem clamp(1.5rem,5vw,5rem); background: var(--surface); }
        .testi-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(280px,1fr)); gap: 1.25rem; max-width: 1080px; margin: 0 auto; }
        .testi-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 1.75rem; transition: box-shadow .25s; }
        .testi-card:hover { box-shadow: 0 6px 28px rgba(0,0,0,.06); }
        .stars { display: flex; gap: 2px; margin-bottom: 1rem; }
        .stars span { color: var(--amber); font-size: .95rem; }
        .testi-text { font-size: .9rem; color: var(--muted); line-height: 1.72; margin-bottom: 1.25rem; }
        .testi-author { display: flex; align-items: center; gap: .75rem; }
        .avatar { width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: .8rem; color: white; flex-shrink: 0; }
        .author-name { font-size: .875rem; font-weight: 700; }
        .author-loc { font-size: .75rem; color: var(--subtle); }

        /* CTA BAND */
        .cta-band { background: var(--blue); padding: 6rem clamp(1.5rem,5vw,5rem); text-align: center; position: relative; overflow: hidden; }
        .cta-band::before { content: ''; position: absolute; inset: 0; background-image: radial-gradient(circle,rgba(255,255,255,.07) 1px,transparent 1px); background-size: 24px 24px; }
        .cta-inner { position: relative; z-index: 1; }
        .cta-band h2 { font-size: clamp(1.9rem,3.5vw,3rem); font-weight: 800; color: white; letter-spacing: -.04em; max-width: 620px; margin: 0 auto; }
        .cta-band p { color: rgba(255,255,255,.72); margin: 1rem auto 0; max-width: 460px; line-height: 1.72; }
        .btn-white { display: inline-block; margin-top: 2rem; padding: .9rem 2.2rem; background: white; color: var(--blue); border-radius: var(--r-md); font-weight: 800; font-size: .97rem; text-decoration: none; box-shadow: 0 8px 28px rgba(0,0,0,.15); transition: transform .2s, box-shadow .2s; }
        .btn-white:hover { transform: translateY(-2px); box-shadow: 0 12px 36px rgba(0,0,0,.2); }

        /* FOOTER */
        footer { background: var(--ink); color: rgba(255,255,255,.5); padding: 4rem clamp(1.5rem,5vw,5rem) 2rem; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem; }
        .footer-brand { font-weight: 800; font-size: 1rem; color: white; margin-bottom: .5rem; display: flex; align-items: center; gap: 8px; }
        .footer-desc { font-size: .84rem; line-height: 1.7; }
        .footer-col h5 { color: white; font-size: .84rem; font-weight: 700; margin-bottom: 1rem; }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: .55rem; }
        .footer-col a { color: rgba(255,255,255,.45); font-size: .84rem; text-decoration: none; transition: color .2s; }
        .footer-col a:hover { color: white; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.08); padding-top: 1.5rem; text-align: center; font-size: .78rem; }

        /* REVEAL */
        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .55s ease, transform .55s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* RESPONSIVE */
        @media (max-width: 960px) {
            .how-grid { grid-template-columns: 1fr; gap: 3rem; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 2.5rem; }
            .stats { grid-template-columns: repeat(2,1fr); }
            .stat-item:nth-child(2) { border-right: none; }
            .stat-item:nth-child(3) { border-top: 1px solid var(--border); }
        }
        @media (max-width: 640px) {
            .nav-links { display: none; }
            .nav-actions .btn-ghost { display: none; }
            .hamburger { display: block; }
            .footer-grid { grid-template-columns: 1fr; gap: 2rem; }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav id="navbar">
    <a href="#" class="nav-logo">
        ApriArga
    </a>

    <ul class="nav-links">
        <li><a href="#beranda">Beranda</a></li>
        <li><a href="#fitur">Fitur</a></li>
        <li><a href="#cara-kerja">Cara Kerja</a></li>
        <li><a href="#statistik">Statistik</a></li>
        @auth
            <li><a href="{{ route('aduan.create') }}">Buat Aduan</a></li>
            <li><a href="{{ route('aduan.index') }}">Lihat Aduan</a></li>
              @if(auth()->user()->role == 'admin')
            <li><a href="/admin/aduan" style="color:#F59E0B;font-weight:700;">
                Admin Panel
            </a></li>
        @endif
        @endauth
    </ul>

    <div class="nav-actions">
        @guest
            <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
            <a href="{{ route('register') }}" class="btn-blue">Daftar</a>
        @endguest
        @auth
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button class="btn-ghost" type="submit">Logout</button>
            </form>
        @endauth
    </div>

    <button class="hamburger" id="ham-btn" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
</nav>

{{-- HERO --}}
<section class="hero" id="beranda">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <div class="hero-pill">
            <span class="dot"></span>
            Platform Pengaduan Resmi Digital
        </div>
        <h1>Layanan <span class="highlight">Pengaduan</span><br>Masyarakat</h1>
        <p class="hero-sub">Sampaikan aspirasi Anda dengan mudah dan transparan. Kami memastikan setiap suara didengar dan ditindaklanjuti.</p>
        <div class="hero-cta">
            @auth
                <a href="{{ route('aduan.create') }}" class="btn-hero">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Buat Aduan Sekarang
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-hero">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Sampaikan Pengaduan
                </a>
            @endauth
            <a href="#cara-kerja" class="btn-hero-sec">Pelajari Cara Kerja</a>
        </div>
        <div class="hero-trust">
            <div class="trust-item">
                <svg class="trust-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Terverifikasi Resmi
            </div>
            <div class="trust-sep"></div>
            <div class="trust-item">
                <svg class="trust-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Data Terlindungi
            </div>
            <div class="trust-sep"></div>
            <div class="trust-item">
                <svg class="trust-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Respon Cepat
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<div class="stats" id="statistik">
    <div class="stat-item">
        <span class="stat-number" data-count="{{ $totalAduan ?? 1586 }}">0</span>
        <span class="stat-label">Pengaduan Masuk</span>
    </div>
    <div class="stat-item">
        <span class="stat-number">24/7</span>
        <span class="stat-label">Layanan Aktif</span>
    </div>
    <div class="stat-item">
        <span class="stat-number">10k+</span>
        <span class="stat-label">Pengguna Terdaftar</span>
    </div>
    <div class="stat-item">
        <span class="stat-number">5.0</span>
        <span class="stat-label">Rating Kepuasan</span>
    </div>
</div>

{{-- FITUR --}}
<section class="features" id="fitur">
    <div class="section-header">
        <span class="section-eyebrow">Fitur Unggulan</span>
        <h2 class="section-title">Semua yang Anda Butuhkan</h2>
        <p class="section-sub">Platform modern yang dirancang untuk kemudahan warga dan transparansi pemerintah.</p>
    </div>
    <div class="features-grid">
        <div class="feat-card reveal">
            <div class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
            <h3>Pengaduan Mudah</h3>
            <p>Formulir simpel dan intuitif. Lampirkan foto atau dokumen pendukung dalam hitungan detik.</p>
        </div>
        <div class="feat-card reveal">
            <div class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg></div>
            <h3>Notifikasi Real-time</h3>
            <p>Terima pembaruan status pengaduan secara langsung melalui notifikasi dan email.</p>
        </div>
        <div class="feat-card reveal">
            <div class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
            <h3>Pantau Progres</h3>
            <p>Lacak status dari diterima hingga selesai dengan timeline yang jelas dan transparan.</p>
        </div>
        <div class="feat-card reveal">
            <div class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></div>
            <h3>Aman & Rahasia</h3>
            <p>Data dan identitas Anda terlindungi. Tersedia opsi pengaduan secara anonim.</p>
        </div>
        <div class="feat-card reveal">
            <div class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
            <h3>Multi-instansi</h3>
            <p>Pengaduan diteruskan otomatis ke instansi yang tepat sesuai kategori dan wilayah.</p>
        </div>
        <div class="feat-card reveal">
            <div class="feat-icon"><svg fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg></div>
            <h3>Statistik Publik</h3>
            <p>Dashboard terbuka yang memperlihatkan kinerja penanganan pengaduan secara transparan.</p>
        </div>
    </div>
</section>

{{-- CARA KERJA --}}
<section class="how" id="cara-kerja">
    <div class="how-grid">
        <div>
            <span class="section-eyebrow">Cara Kerja</span>
            <h2 class="section-title">3 Langkah untuk<br>Menyampaikan Aduan</h2>
            <div class="steps">
                <div class="step reveal">
                    <div class="step-num">1</div>
                    <div class="step-body">
                        <h4>Daftar & Masuk</h4>
                        <p>Buat akun gratis menggunakan email. Verifikasi berlangsung kurang dari 2 menit.</p>
                    </div>
                </div>
                <div class="step reveal">
                    <div class="step-num">2</div>
                    <div class="step-body">
                        <h4>Tulis Pengaduan</h4>
                        <p>Isi formulir dengan detail yang jelas. Lampirkan foto atau dokumen pendukung jika ada.</p>
                    </div>
                </div>
                <div class="step reveal">
                    <div class="step-num">3</div>
                    <div class="step-body">
                        <h4>Pantau & Terima Respons</h4>
                        <p>Lacak status secara real-time dan terima respons resmi dari instansi terkait.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mock-wrap reveal">
            <div class="mock-card">
                <div class="mock-row">
                    <span class="mock-id">Pengaduan #2025-0142</span>
                    <span class="badge badge-amber">Diproses</span>
                </div>
                <div class="mock-divider"></div>
                <div class="mock-field"><span class="mock-lbl">Kategori</span><span class="mock-val">Infrastruktur Jalan</span></div>
                <div class="mock-field"><span class="mock-lbl">Lokasi</span><span class="mock-val">Jl. Sudirman No. 45, Denpasar</span></div>
                <div class="mock-field"><span class="mock-lbl">Instansi</span><span class="mock-val">Dinas PUPR Kota Denpasar</span></div>
                <div class="mock-field">
                    <span class="mock-lbl">Progres Penanganan</span>
                    <div class="progress-track"><div class="progress-fill"></div></div>
                    <span class="progress-hint">65% — Tim sedang di lapangan</span>
                </div>
                <div class="mock-divider"></div>
                <div class="mock-field"><span class="mock-lbl">Respons Terakhir</span><span class="mock-val">"Tim lapangan akan tiba Jumat, 18 Apr 2025."</span></div>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section class="testi">
    <div class="section-header">
        <span class="section-eyebrow">Testimoni</span>
        <h2 class="section-title">Dipercaya Ribuan Warga</h2>
        <p class="section-sub">Pengalaman nyata masyarakat yang telah merasakan manfaat LaporMas.</p>
    </div>
    <div class="testi-grid">
        <div class="testi-card reveal">
            <div class="stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
            <p class="testi-text">"Pengaduan saya tentang lampu jalan yang mati ditangani dalam 3 hari. Sangat cepat dan membantu warga sekitar!"</p>
            <div class="testi-author">
                <div class="avatar" style="background:#2563EB;">BW</div>
                <div><div class="author-name">Budi Wijaya</div><div class="author-loc">Warga Denpasar Selatan</div></div>
            </div>
        </div>
        <div class="testi-card reveal">
            <div class="stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
            <p class="testi-text">"Akhirnya ada platform yang benar-benar menghubungkan warga dengan pemerintah. Transparan dan mudah digunakan."</p>
            <div class="testi-author">
                <div class="avatar" style="background:#7C3AED;">SR</div>
                <div><div class="author-name">Sari Rahayu</div><div class="author-loc">Warga Badung</div></div>
            </div>
        </div>
        <div class="testi-card reveal">
            <div class="stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
            <p class="testi-text">"Fitur notifikasi real-time sangat membantu. Saya bisa memantau perkembangan pengaduan kapan saja dan di mana saja."</p>
            <div class="testi-author">
                <div class="avatar" style="background:#059669;">MA</div>
                <div><div class="author-name">Made Ariana</div><div class="author-loc">Warga Gianyar</div></div>
            </div>
        </div>
    </div>
</section>

{{-- CTA BAND --}}
<div class="cta-band">
    <div class="cta-inner">
        <h2>Suara Anda Penting untuk Kemajuan Daerah</h2>
        <p>Bergabunglah bersama ribuan warga yang aktif berpartisipasi dalam pembangunan melalui LaporMas.</p>
        @auth
            <a href="{{ route('aduan.create') }}" class="btn-white">Buat Aduan Sekarang</a>
        @else
            <a href="{{ route('register') }}" class="btn-white">Daftar Sekarang — Gratis</a>
        @endauth
    </div>
</div>

{{-- FOOTER --}}
<footer>
    <div class="footer-grid">
        <div>
            <div class="footer-brand">
                <div class="logo-icon" style="width:28px;height:28px;border-radius:7px;">
                    <svg viewBox="0 0 20 20" fill="none" style="width:14px;height:14px;">
                        <path d="M3 5h14M3 10h9M3 15h6" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                LaporMas
            </div>
            <p class="footer-desc">Platform pengaduan masyarakat digital yang transparan dan akuntabel untuk Indonesia yang lebih baik.</p>
        </div>
        <div class="footer-col">
            <h5>Layanan</h5>
            <ul>
                <li><a href="#">Sampaikan Pengaduan</a></li>
                <li><a href="#">Lacak Pengaduan</a></li>
                <li><a href="#">Statistik Publik</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h5>Perusahaan</h5>
            <ul>
                <li><a href="#">Tentang Kami</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Karir</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h5>Dukungan</h5>
            <ul>
                <li><a href="#">Pusat Bantuan</a></li>
                <li><a href="#">Kebijakan Privasi</a></li>
                <li><a href="#">Syarat &amp; Ketentuan</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; {{ date('Y') }} LaporMas. Seluruh hak cipta dilindungi.
    </div>
</footer>

<script>
    const nav = document.getElementById('navbar');
    window.addEventListener('scroll', () => nav.classList.toggle('scrolled', scrollY > 20));

    document.getElementById('ham-btn').addEventListener('click', () => {
        const nl = document.querySelector('.nav-links');
        const open = nl.dataset.open === '1';
        if (open) {
            nl.removeAttribute('style');
            nl.dataset.open = '0';
        } else {
            Object.assign(nl.style, { display:'flex', flexDirection:'column', gap:'0', position:'absolute', top:'66px', left:'0', right:'0', background:'white', padding:'1rem 5%', borderBottom:'1px solid #E2E8F0', zIndex:'99' });
            nl.querySelectorAll('a').forEach(a => Object.assign(a.style, { padding:'.75rem 0', display:'block' }));
            nl.dataset.open = '1';
        }
    });

    const counters = document.querySelectorAll('.stat-number[data-count]');
    const cObs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target, target = parseInt(el.dataset.count);
            let n = 0, step = target / 60;
            const t = setInterval(() => {
                n += step;
                if (n >= target) { el.textContent = target.toLocaleString('id-ID'); clearInterval(t); return; }
                el.textContent = Math.floor(n).toLocaleString('id-ID');
            }, 16);
            cObs.unobserve(el);
        });
    }, { threshold: .3 });
    counters.forEach(c => cObs.observe(c));

    const rObs = new IntersectionObserver(entries => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('visible'), i * 80);
                rObs.unobserve(e.target);
            }
        });
    }, { threshold: .12 });
    document.querySelectorAll('.reveal').forEach(el => rObs.observe(el));
</script>
</body>
</html>