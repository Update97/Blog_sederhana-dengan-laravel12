<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Make your dream come true</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- @vite(['resource/css/app.css', 'resource/js/app.js']) --}}
    <style>
        .main-wrapper {
            display: flex;
            flex-direction: column;
            /* Default: Atas-Bawah (Mobile) */
        }

        @media (min-width: 768px) {
            .main-wrapper {
                flex-direction: row;
                /* Desktop: Samping-Sampingan */
            }
        }

        .content {
            flex: 1;
            padding: 1.5rem;
            width: 100%;
        }
    </style>
</head>

<body>
    @include('Layout.navbar')

    <div class="main-wrapper">
        @include('Layout.Sidebar')

        <main class="content">
            @yield('content')
        </main>
    </div>

    @include('Layout.footer')
   
    <script>
        const menuBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.querySelector('.sidebar');

        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });

        // Menutup sidebar jika mengklik di luar area sidebar (opsional)
        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>

