<nav class="navbar-custom border-bottom border-dark">
    <div class="nav-brand">
        <a href="/home">Yoga<span>blog!</span></a>
    </div>

    <ul class="nav-menu">
        <li><a class="nav-link active" href="/home">Home</a></li>
        

        @auth
            @if (Auth::user()->role == 'superadmin' || Auth::user()->role == 'pengunjung')
                <li><a class="nav-link" href="/pengunjung">Sobat Code</a></li>
            @endif
            {{-- Menu khusus SUPERADMIN --}}
            @if (Auth::user()->role == 'superadmin')
                <li><a class="nav-link" href="/portofolio">Portfolio</a></li>
                <li><a class="nav-link" href="/aboutme">About Me</a></li>
            @endif
        @endauth

        <li><a class="nav-link" href="/blog">Blog</a></li>
    </ul>

    <div class="nav-actions">
        @guest
            {{-- Muncul jika BELUM LOGIN --}}
            <a href="/login" class="btn-cv bg-dark">Get Started</a>
        @else
            {{-- Muncul jika SUDAH LOGIN --}}
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-cv" style="border:none; cursor:pointer;">Logout</button>
            </form>
        @endguest
    </div>
</nav>
