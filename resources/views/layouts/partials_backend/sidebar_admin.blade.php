<div class="user-panel mt-3 mb-3 pb-3 d-flex">
    <div class="image">
        <img src="{{ asset('image/laravel_logo_red.png') }}" class="img-fluid" alt="">
    </div>
    <div class="info">
        <a href="{{ route('dashboard.index') }}" class="d-block text-light">CV Builder Test</a>
    </div>
</div>

<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
            <a href="{{ route('dashboard.index') }}" class="nav-link @yield('nav-dashboard')">
                <i class="nav-icon fa-solid fa-building-columns"></i>
                <p class="text-light">Main Dashboard</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('about.index') }}" class="nav-link @yield('nav-about')">
                <i class="nav-icon fa-solid fa-book"></i>
                <p class="text-light">About Me</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('education.index') }}" class="nav-link @yield('nav-education')">
                <i class="nav-icon fa-solid fa-building-columns"></i>
                <p class="text-light">Education Level</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('practical.index') }}" class="nav-link @yield('nav-practical')">
                <i class="nav-icon fa-solid fa-building-columns"></i>
                <p class="text-light">Practical</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('organisational.index') }}" class="nav-link @yield('nav-organisational')">
                <i class="nav-icon fa-solid fa-building-columns"></i>
                <p class="text-light">Organisational</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('achievement.index') }}" class="nav-link @yield('nav-achievement')">
                <i class="nav-icon fa-solid fa-building-columns"></i>
                <p class="text-light">Achievement</p>
            </a>
        </li>
    </ul>
</nav>