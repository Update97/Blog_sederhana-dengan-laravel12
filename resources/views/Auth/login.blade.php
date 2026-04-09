<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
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
            <h1>Login Disini</h1>
            <p>Silahkan masuk ke akun blog Anda</p>
        </div>

        <form action="/login" method="POST" class="login-form">
            @csrf
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="input-underline" placeholder="nama@gmail.com">
            </div>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="input-underline" placeholder="••••••••">
            </div>
            <label class="remember-me">
                <input type="checkbox"> Ingat saya
            </label>

            <button type="submit" class="btn-black">Masuk Sekarang</button>
        </form>

        <p class="register-text">
            Belum punya akun? <a href="/register">Daftar sekarang</a>
        </p>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
