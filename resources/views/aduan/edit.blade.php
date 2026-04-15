<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Aduan</title>

<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
body {
    font-family:'Sora',sans-serif;
    background:#F8FAFD;
    margin:0;
}

nav {
    position:fixed;
    top:0; left:0; right:0;
    height:66px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 4rem;
    background:rgba(255,255,255,0.9);
    backdrop-filter:blur(20px);
    border-bottom:1px solid #E2E8F0;
}

.nav-logo {
    font-weight:800;
    color:#2563EB;
    text-decoration:none;
}

.container {
    max-width:600px;
    margin:120px auto;
    background:white;
    padding:2rem;
    border-radius:16px;
    border:1px solid #E2E8F0;
}

.title {
    font-size:1.6rem;
    font-weight:800;
    margin-bottom:1.5rem;
}

.form-group {
    margin-bottom:1rem;
}

label {
    font-size:.8rem;
    font-weight:600;
}

input, textarea, select {
    width:100%;
    padding:.6rem;
    border:1px solid #E2E8F0;
    border-radius:8px;
    margin-top:.3rem;
}

button {
    margin-top:1rem;
    padding:.7rem;
    background:#2563EB;
    color:white;
    border:none;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
}

</style>
</head>
<body>

<nav>
    <a href="/" class="nav-logo">LaporMas</a>
</nav>

<div class="container">
    <div class="title">Edit Aduan</div>

    <form action="{{ route('aduan.update', $aduan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="judul" value="{{ $aduan->judul }}">
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id">
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" 
                        {{ $aduan->kategori_id == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi" value="{{ $aduan->lokasi }}">
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi">{{ $aduan->deskripsi }}</textarea>
        </div>

        <div class="form-group">
            <label>Foto (opsional)</label>
            <input type="file" name="foto">
        </div>

        <button type="submit">Update Aduan</button>
    </form>
</div>

</body>
</html>