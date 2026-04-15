<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Apriarga</title>

    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Sora', sans-serif;
            background: linear-gradient(145deg,#EFF6FF,#F8FAFD);
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-container {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(37,99,235,.15);
            border: 1px solid #E2E8F0;
        }

        .login-title {
            font-size: 1.8rem;
            font-weight: 800;
            text-align: center;
            color: #0F172A;
        }

        .login-sub {
            text-align: center;
            color: #64748B;
            font-size: .9rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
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

        .btn-login {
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

        .btn-login:hover {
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

<div class="login-container">
    <div class="login-title">Masuk ke LaporMas</div>
    <div class="login-sub">Silakan login untuk melanjutkan pengaduan</div>

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required autofocus>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="extra">
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
    </div>

    <div class="back">
        <a href="/">← Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>