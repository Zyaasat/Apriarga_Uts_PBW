<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aduan - LaporMas</title>

    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Sora', sans-serif;
            background: #F8FAFD;
            margin: 0;
        }

        /* NAVBAR */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 66px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid #E2E8F0;
            z-index: 999;
        }

        .nav-logo {
            font-weight: 800;
            color: #2563EB;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-links a {
            text-decoration: none;
            color: #64748B;
            font-weight: 500;
        }

        .nav-links a:hover {
            color: #2563EB;
        }

        /* CONTAINER */
        .container {
            padding: 110px 5% 60px;
            max-width: 900px;
            margin: auto;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 18px;
            padding: 2rem;
            border: 1px solid #E2E8F0;
        }

        /* TITLE */
        .title {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: .8rem;
        }

        /* BADGE */
        .badge {
            display: inline-block;
            font-size: .75rem;
            padding: .3rem .7rem;
            border-radius: 999px;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .proses {
            background: #FEF3C7;
            color: #92400E;
        }

        .selesai {
            background: #DCFCE7;
            color: #166534;
        }

        /* INFO */
        .info {
            font-size: .85rem;
            color: #64748B;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        /* DESC */
        .desc {
            margin-top: 1rem;
            font-size: .95rem;
            line-height: 1.8;
            color: #0F172A;
        }

        /* IMAGE */
        .img {
            width: 100%;
            border-radius: 14px;
            margin-top: 1.2rem;
        }

        /* BACK */
        .back {
            display: inline-block;
            margin-bottom: 1.2rem;
            text-decoration: none;
            color: #2563EB;
            font-weight: 600;
            font-size: .85rem;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a href="/" class="nav-logo">LaporMas</a>

    <div class="nav-links">
        <a href="/">Beranda</a>
        <a href="{{ route('aduan.index') }}">Aduan</a>
        <a href="{{ route('aduan.create') }}">Buat Aduan</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container">

    <a href="{{ route('aduan.index') }}" class="back">← Kembali ke daftar aduan</a>

    <div class="card">

        <div class="title">{{ $aduan->judul }}</div>

        @if($aduan->status == 'selesai')
            <div class="badge selesai">Selesai</div>
        @else
            <div class="badge proses">Diproses</div>
        @endif

        <div class="info">
            <b>Kategori:</b> {{ $aduan->kategori->nama ?? '-' }} <br>
            <b>Lokasi:</b> {{ $aduan->lokasi }} <br>
            <b>Pelapor:</b> {{ $aduan->user->name ?? '-' }} <br>
            <b>Tanggal:</b> {{ $aduan->created_at->format('d M Y') }}
        </div>

        <div class="desc">
            {{ $aduan->deskripsi }}
        </div>

        @if($aduan->foto)
            <img src="{{ asset('storage/'.$aduan->foto) }}" class="img">
        @endif

        <!-- TANGGAPAN ADMIN -->
<div style="margin-top:25px; padding:20px; border:1px solid #E2E8F0; border-radius:14px; background:#F8FAFD;">

    <div style="font-weight:800; color:#2563EB; margin-bottom:10px;">
        Tanggapan Admin
    </div>

    @if($aduan->tanggapan)
        <div style="font-size:.95rem; color:#334155; line-height:1.7;">
            {{ $aduan->tanggapan }}
        </div>
    @else
        <div style="font-size:.9rem; color:#94A3B8;">
            Belum ada tanggapan dari admin.
        </div>
    @endif

</div>

    </div>

</div>

</body>
</html>