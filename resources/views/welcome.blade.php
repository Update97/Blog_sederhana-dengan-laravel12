<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fundamental Blog</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital,wght@0,700;1,700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>

<body>
    <div class="welcome-page">
        <header class="main-header">
            <div class="container">
                <div class="nav-brand">
                    <a href="#">Yoga<span>blog!</span></a>
                </div>

                <nav class="top-nav">
                    <div class="nav-menu">
                        <a href="#">Cerita</a>
                        <a href="#">Eksplorasi</a>
                        <a href="#">Tulis blog</a>
                    </div>
                    <div class="auth-actions">
                        <a href="{{ route('login') }}" class="link-login">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-cta">Mulai Menulis</a>
                    </div>
                </nav>
            </div>
        </header>

        <main>
            <section class="hero-section">
                <div class="container hero-grid">
                    <div class="hero-text">
                        <span class="eyebrow">Wadah Ide & Inspirasi by:Youtube</span>
                        <h1>Blog belajar<br><em>Laravel</em> pemula</h1>
                        <p>Blog dengan Framework Laravel 12, semoga awal yang baik.</p>
                        <div class="hero-buttons">
                            <a href="#" class="btn-primary">Telusuri Bacaan --></a>
                        </div>
                    </div>

                    <div class="hero-visual">
                        <div class="abstract-shape"></div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="minimal-footer">
            <div class="container">
                <p>&copy; {{ date('l, d F Y H:i') }} Fundamental laravel12 Blog. Yoga.ant</p>
            </div>
        </footer>
    </div>
</body>

</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    
</body>
</html>