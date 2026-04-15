<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buat Aduan - ApriArga</title>

<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Sora',sans-serif;
    background:#F8FAFD;
}

nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 999;
    height: 66px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 clamp(1.5rem,5vw,4rem);
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(20px) saturate(160%);
    border-bottom: 1px solid rgba(226,232,240,.7);
}

.nav-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 800;
    color: #2563EB;
    text-decoration: none;
}

.logo-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    overflow:hidden;
}

.logo-icon img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.nav-links {
    display: flex;
    gap: 2rem;
    list-style: none;
}

.nav-links a {
    font-size: .875rem;
    font-weight: 500;
    color: #64748B;
    text-decoration: none;
}

.nav-links a:hover {
    color: #2563EB;
}

.nav-actions {
    display: flex;
    gap: .6rem;
    align-items: center;
}

.btn-ghost {
    padding: .5rem 1.1rem;
    border-radius: 8px;
    border: 1.5px solid #E2E8F0;
    background: transparent;
    font-weight: 600;
    cursor: pointer;
}

.btn-blue {
    padding: .5rem 1.1rem;
    border-radius: 8px;
    background: #2563EB;
    color: white;
    border: none;
    font-weight: 600;
    cursor: pointer;
}


.container{
    max-width:700px;
    margin:120px auto;
    padding:0 1.5rem;
}

.card{
    background:white;
    border:1px solid #E2E8F0;
    border-radius:18px;
    padding:2rem;
}

.title{
    font-size:1.6rem;
    font-weight:800;
    margin-bottom:1.5rem;
}

input, select, textarea{
    width:100%;
    margin-bottom:1rem;
    padding:.8rem;
    border:1px solid #E2E8F0;
    border-radius:10px;
    font-family:Sora;
    font-size:.9rem;
}

button.submit{
    width:100%;
    padding:.9rem;
    background:#2563EB;
    color:white;
    border:none;
    border-radius:10px;
    font-weight:700;
    cursor:pointer;
}

button.submit:hover{
    background:#1D4ED8;
}
</style>
</head>

<body>

<nav id="navbar">
    <a href="#" class="nav-logo">
        ApriArga
    </a>

    <ul class="nav-links">
        <li><a href="/">Beranda</a></li>
        <li><a href="{{ route('aduan.index') }}">Aduan</a></li>
        <li><a href="{{ route('aduan.create') }}">Buat Aduan</a></li>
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


<div class="container">
    <div class="card">
        <div class="title">Buat Pengaduan</div>

        <form method="POST" action="{{ route('aduan.store') }}" enctype="multipart/form-data">
            @csrf

            <input type="text" name="judul" placeholder="Judul aduan" required>

            <textarea name="deskripsi" rows="5" placeholder="Deskripsi aduan" required></textarea>

            <select name="kategori_id" required>
                <option value="">Pilih Kategori</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                @endforeach
            </select>

            <input type="text" name="lokasi" placeholder="Lokasi" required>

            <input type="file" name="foto">

            <button class="submit" type="submit">Kirim Aduan</button>
        </form>
    </div>
</div>

</body>
</html>