<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Aduan</title>

<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;800&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
    font-family:Sora;
    background:#F8FAFD;
}


nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 66px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 clamp(1.5rem,5vw,4rem);
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(20px) saturate(160%);
    border-bottom: 1px solid rgba(226,232,240,.7);
    z-index: 999;
}

.nav-logo {
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:800;
    color:#2563EB;
    text-decoration:none;
}

.logo-icon{
    width:36px;
    height:36px;
    border-radius:10px;
    overflow:hidden;
}

.logo-icon img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.nav-links{
    display:flex;
    gap:2rem;
    list-style:none;
}

.nav-links a{
    font-size:.875rem;
    font-weight:500;
    color:#64748B;
    text-decoration:none;
}

.nav-links a:hover{
    color:#2563EB;
}

.nav-actions{
    display:flex;
    gap:.6rem;
    align-items:center;
}

.btn-ghost{
    padding:.5rem 1.1rem;
    border-radius:8px;
    border:1.5px solid #E2E8F0;
    background:transparent;
    font-weight:600;
    cursor:pointer;
}

.btn-blue{
    padding:.5rem 1.1rem;
    border-radius:8px;
    background:#2563EB;
    color:white;
    border:none;
    font-weight:600;
    cursor:pointer;
}


.container{
    max-width:1100px;
    margin:110px auto;
    padding:0 1.5rem;
}

.card{
    background:white;
    border:1px solid #E2E8F0;
    border-radius:16px;
    padding:1.5rem;
    margin-bottom:1rem;
}

.title{
    font-weight:800;
    font-size:1.2rem;
    margin-bottom:.5rem;
}

.meta{
    font-size:.85rem;
    color:#64748B;
    margin-bottom:.8rem;
}

.badge{
    display:inline-block;
    padding:.3rem .7rem;
    border-radius:999px;
    font-size:.75rem;
    font-weight:700;
}

.pending{background:#FEF3C7;color:#92400E}
.diproses{background:#DBEAFE;color:#1D4ED8}
.selesai{background:#DCFCE7;color:#166534}


select, textarea{
    width:100%;
    margin-top:.6rem;
    padding:.65rem;
    border:1px solid #E2E8F0;
    border-radius:10px;
    font-family:Sora;
    font-size:.85rem;
}


button{
    width:100%;
    padding:.65rem 1rem;
    border-radius:10px;
    border:none;
    font-weight:600;
    cursor:pointer;
    font-family:Sora;
    font-size:.85rem;
    transition:.2s;
    margin-top:.6rem;
}


form.update-form button{
    background:#2563EB;
    color:white;
}
form.update-form button:hover{
    background:#1D4ED8;
}


form.delete-form button{
    background:#EF4444;
    color:white;
}
form.delete-form button:hover{
    background:#DC2626;
}


.actions{
    margin-top:12px;
    display:flex;
    flex-direction:column;
    gap:10px;
}
</style>
</head>

<body>

<nav id="navbar">
    <a href="#" class="nav-logo">
        <div class="logo-icon">
        </div>
        ApriArga
    </a>

    <ul class="nav-links">
        <li><a href="/">Beranda</a></li>
        <li><a href="{{ route('aduan.index') }}">Aduan</a></li>
        <li><a href="{{ route('aduan.create') }}">Buat Aduan</a></li>

        @auth
            @if(auth()->user()->role === 'admin')
                <li><a href="/admin/aduan">Admin</a></li>
            @endif
        @endauth
    </ul>

    <div class="nav-actions">
        @guest
            <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
            <a href="{{ route('register') }}" class="btn-blue">Daftar</a>
        @endguest

        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn-ghost">Logout</button>
            </form>
        @endauth
    </div>
</nav>

{{-- CONTENT --}}
<div class="container">

@foreach($aduans as $a)

<div class="card">

    <div class="title">{{ $a->judul }}</div>

    <div class="meta">
        {{ $a->user->name ?? '-' }}
        • {{ $a->kategori->nama ?? 'Tidak ada kategori' }}
        • {{ $a->lokasi ?? '-' }}
    </div>

    <span class="badge {{ $a->status }}">
        {{ $a->status }}
    </span>

    <p style="margin-top:10px;color:#475569">
        {{ $a->deskripsi }}
    </p>

    <div class="actions">

        {{-- UPDATE --}}
        <form method="POST" action="/admin/aduan/{{ $a->id }}/update" class="update-form">
            @csrf

            <select name="status">
                <option value="pending" {{ $a->status=='pending'?'selected':'' }}>Pending</option>
                <option value="diproses" {{ $a->status=='diproses'?'selected':'' }}>Diproses</option>
                <option value="selesai" {{ $a->status=='selesai'?'selected':'' }}>Selesai</option>
            </select>

            <textarea name="tanggapan" placeholder="Tanggapan admin...">{{ $a->tanggapan }}</textarea>

            <button type="submit">Simpan Perubahan</button>
        </form>

        {{-- DELETE --}}
        <form method="POST"
              action="/admin/aduan/{{ $a->id }}"
              class="delete-form"
              onsubmit="return confirm('Yakin ingin menghapus aduan ini?')">

            @csrf
            @method('DELETE')

            <button type="submit">Hapus Aduan</button>
        </form>

    </div>

</div>

@endforeach

</div>

</body>
</html>