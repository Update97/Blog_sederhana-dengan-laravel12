<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="otp-container">
        <div class="otp-card">
            <div class="text-center">
                <h4 class="otp-title">Verifikasi Akun</h4>
                <p class="text-muted small">Kode OTP telah dikirimkan ke:</p>
                <span class="email-display">{{ session('email_for_otp') }}</span>

                @if (session('error'))
                    <div class="alert alert-danger py-2 small" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('verify.otp.process') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <input type="text" name="otp" class="form-control otp-input" placeholder="000000"
                            maxlength="6" inputmode="numeric" required autofocus>
                        @error('otp')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-verify">Verifikasi Sekarang</button>
                </form>

                <div class="mt-4">
                    <a href="#" class="resend-link">Tidak menerima kode? <span>Kirim Ulang</span></a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
