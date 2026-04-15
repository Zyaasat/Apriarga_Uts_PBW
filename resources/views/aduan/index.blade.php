<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Aduan</title>

    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --blue:#2563EB;
            --blue-light:#EFF6FF;
            --border:#E2E8F0;
            --ink:#0F172A;
            --muted:#64748B;
            --red:#DC2626;
        }

        body {
            font-family:'Sora',sans-serif;
            background:#F8FAFD;
        }

        nav {
            position: fixed;
            top:0; left:0; right:0;
            height:66px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 4rem;
            background:rgba(255,255,255,0.9);
            backdrop-filter:blur(20px);
            border-bottom:1px solid rgba(226,232,240,.7);
            z-index:999;
        }

        .nav-logo {
            font-weight:800;
            color:var(--blue);
            text-decoration:none;
        }

        .nav-links {
            display:flex;
            gap:2rem;
            list-style:none;
        }

        .nav-links a {
            font-size:.85rem;
            color:var(--muted);
            text-decoration:none;
        }

        .nav-actions {
            display:flex;
            gap:.6rem;
            align-items:center;
        }

        .btn-ghost {
            padding:.5rem 1rem;
            border:1px solid var(--border);
            border-radius:8px;
            background:none;
            cursor:pointer;
            font-weight:600;
        }

        /* DELETE STYLE */
        .btn-delete {
            border-color:#FECACA;
            color:var(--red);
        }

        .btn-delete:hover {
            background:#FEF2F2;
        }

        .container {
            max-width:1100px;
            margin:110px auto 50px;
            padding:0 1.5rem;
        }

        .title {
            font-size:2rem;
            font-weight:800;
            margin-bottom:1.5rem;
        }

        .alert {
            background:#DCFCE7;
            color:#166534;
            padding:12px 16px;
            border-radius:10px;
            margin-bottom:20px;
            font-weight:600;
        }

        .grid {
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:1rem;
        }

        .card {
            background:white;
            border:1px solid var(--border);
            border-radius:16px;
            padding:1.5rem;
            transition:.2s;
        }

        .card:hover {
            transform:translateY(-4px);
            box-shadow:0 10px 30px rgba(0,0,0,.05);
        }

        .card img {
            width:100%;
            height:160px;
            object-fit:cover;
            border-radius:10px;
            margin-bottom:.8rem;
        }

        .judul {
            font-weight:700;
            margin-bottom:.5rem;
        }

        .meta {
            font-size:.8rem;
            color:var(--muted);
            margin-bottom:.8rem;
        }

        .desc {
            font-size:.9rem;
            margin-bottom:1rem;
            color:#475569;
        }

        .badge {
            font-size:.7rem;
            padding:.25rem .7rem;
            border-radius:100px;
            background:var(--blue-light);
            color:var(--blue);
            font-weight:700;
        }

        .actions {
            margin-top:1rem;
            display:flex;
            gap:.5rem;
            flex-wrap:wrap;
        }

        .btn-detail {
            padding:.45rem .9rem;
            border-radius:8px;
            background:var(--blue-light);
            color:var(--blue);
            font-size:.8rem;
            font-weight:600;
            text-decoration:none;
        }

        .btn-edit {
            padding:.45rem .9rem;
            border-radius:8px;
            background:var(--blue);
            color:white;
            font-size:.8rem;
            font-weight:600;
            text-decoration:none;
        }

    </style>
</head>
<body>

<nav>
    <a href="/" class="nav-logo">ApriArga</a>

    <ul class="nav-links">
        <li><a href="/">Beranda</a></li>
        <li><a href="{{ route('aduan.create') }}">Buat Aduan</a></li>
    </ul>

    <div class="nav-actions">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-ghost">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <div class="title">Dashboard Aduan</div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid">
        @foreach ($aduans as $aduan)
        <div class="card">

            @if($aduan->foto)
                <img src="{{ asset('storage/' . $aduan->foto) }}">
            @endif

            <div class="judul">{{ $aduan->judul }}</div>

            <div class="meta">
                {{ $aduan->kategori->nama ?? '-' }} • {{ $aduan->lokasi }}
            </div>

            <div class="desc">
                {{ Str::limit($aduan->deskripsi, 100) }}
            </div>

            <span class="badge"> {{ ucfirst($aduan->status) }}</span>

            <div class="actions">
                <a href="{{ route('aduan.show', $aduan->id) }}" class="btn-detail">Detail</a>

                @if(auth()->id() == $aduan->user_id)
                    <a href="{{ route('aduan.edit', $aduan->id) }}" class="btn-edit">Edit</a>

                    {{-- DELETE --}}
                    <form action="{{ route('aduan.destroy', $aduan->id) }}" method="POST" class="form-delete">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-ghost btn-delete">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>

        </div>
        @endforeach
    </div>
</div>

<script>
document.querySelectorAll('.form-delete').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        if (confirm('⚠️ Yakin ingin menghapus aduan ini?')) {
            this.submit();
        }
    });
});
</script>

</body>
</html>