<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title></title>
</head>

<body class="main-container" background="{{ asset('pexels.jpg') }}">
    <div class="floating-card">
        @if (session('failed'))
            <div class="alert alert-danger">
                {{ session('failed') }}
            </div>
        @endif
        <div class="header">
            <h1>Daftar Disini</h1>
            <p>Silahkan daftar untuk memulai akun blog Anda</p>
        </div>

        <form action="/register" method="POST" class="login-form">
            @csrf
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label>Nama</label>
                <input type="name" name="name"  class="input-underline" placeholder="Nama anda">
            </div>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"  class="input-underline" placeholder="nama@gmail.com"
                    value="{{ old('email') }}">
            </div>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"  class="input-underline" placeholder="••••••••">
                <i class="fa-regular fa-eye"></i>
            </div>
            @error('confirm_password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password"  class="input-underline"
                    placeholder="••••••••">
                <i class="fa-regular fa-eye"></i>
            </div>

            <button type="submit" class="btn-black">Daftar Sekarang</button>
        </form>

        <p class="register-text">
            Belum punya akun? <a href="/login">Masuk sekarang</a>
        </p>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
