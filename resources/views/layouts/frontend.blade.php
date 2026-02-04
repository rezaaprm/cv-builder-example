<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muhammad Reza Adi Pratama</title>

    {{-- Gunakan / sebelum nama folder jika asset() masih error --}}
    <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap-5.2.3/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/template.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/plugins/fontawesome-free-6.7.2-web/css/all.min.css') }}">

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">
    {{-- Tambahkan pembungkus container agar layout tidak mepet ke kiri --}}
    <main class="container py-5">
        @yield('content')
    </main>

    <script src="{{ asset('bootstrap/bootstrap-5.2.3/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('bootstrap/plugins/fontawesome-free-6.7.2-web/js/all.min.js') }}"></script>
    @stack('scripts')
</body>

</html>