<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar – LaporMas</title>

    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Sora', sans-serif;
            background: linear-gradient(145deg,#EFF6FF,#F8FAFD);
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .register-container {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(37,99,235,.15);
            border: 1px solid #E2E8F0;
        }

        .register-title {
            font-size: 1.8rem;
            font-weight: 800;
            text-align: center;
            color: #0F172A;
        }

        .register-sub {
            text-align: center;
            color: #64748B;
            font-size: .9rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.1rem;
        }

        label {
            font-size: .8rem;
            font-weight: 600;
            color: #64748B;
            display: block;
            margin-bottom: .3rem;
        }

        input {
            width: 100%;
            padding: .7rem .8rem;
            border-radius: 10px;
            border: 1.5px solid #E2E8F0;
            font-family: inherit;
            transition: .2s;
        }

        input:focus {
            border-color: #2563EB;
            outline: none;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        .btn-register {
            width: 100%;
            margin-top: 1rem;
            padding: .8rem;
            border: none;
            border-radius: 10px;
            background: #2563EB;
            color: white;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-register:hover {
            background: #1D4ED8;
        }

        .extra {
            text-align: center;
            margin-top: 1.2rem;
            font-size: .8rem;
        }

        .extra a {
            color: #2563EB;
            text-decoration: none;
            font-weight: 600;
        }

        .extra a:hover {
            text-decoration: underline;
        }

        .back {
            text-align: center;
            margin-top: 1rem;
        }

        .back a {
            font-size: .75rem;
            color: #64748B;
            text-decoration: none;
        }

        .error {
            background: #FEE2E2;
            color: #991B1B;
            padding: .6rem;
            border-radius: 8px;
            font-size: .75rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-title">Buat Akun LaporMas</div>
    <div class="register-sub">Daftar untuk mulai mengirim pengaduan</div>

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn-register">Daftar</button>
    </form>

    <div class="extra">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
    </div>

    <div class="back">
        <a href="/">← Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>