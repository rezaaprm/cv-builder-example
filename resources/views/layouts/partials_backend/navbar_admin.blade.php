<ul class="navbar-nav mr-auto">
    <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
        <span class="nav-link text-muted">Muhammad Reza</span>
    </li>
</ul>

<ul class="navbar-nav ml-auto">
    {{-- Tombol Lihat Website (Kembali ke Halaman Utama) --}}
    <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ url('/') }}" class="nav-link" style="color: #6f42c1;">
            <i class="fa-solid fa-globe mr-2"></i>Lihat CV
        </a>
    </li>

    <li class="nav-item d-none d-sm-inline-block">
        <span class="nav-link text-muted">
            <i class="fa-solid fa-user-gear mr-2"></i>Anda Login sebagai Administrator
        </span>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ url('/welcome') }}" class="nav-link text-danger">
            <i class="fa-solid fa-right-from-bracket mr-2"></i>Logout
        </a>
    </li>
</ul>