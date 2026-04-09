<aside class="sidebar">
    <div class="profile-section">
        <img src="{{ asset('Logo_Yoga.jpg') }}" alt="Profile" class="profile-img">
        <h3 class="profile-name">{{ Auth()->user()->name }}</h3>
    </div>

    <div style="margin-bottom: 1.5rem;">
        <input type="text" placeholder="Search..." style="width: 100%; padding: 0.5rem; border-radius: 8px; border: 1px solid #e2e8f0;">
    </div>

    <div class="dropdown">
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="https://laravel.com/" >#Laravel <span>›</span></a></li>
        <li><a class="dropdown-item" href="#" >#TailwindCSS <span>›</span></a></li>
        <li><a class="dropdown-item" href="#" >#MySQL <span>›</span></a></li>
    </ul>
    Materi Belajar laravel
    </div>

    <div class="sidebar-label">🔗 Social Links</div>
    <ul class="sidebar-menu">
        <li><a href="https://github.com/Update97" class="sidebar-link">GitHub</a></li>
        <li ><a href="#" class="sidebar-link">LinkedIn</a></li>
        <li><a href="#" class="sidebar-link">Twitter</a></li>
    </ul>

</aside>