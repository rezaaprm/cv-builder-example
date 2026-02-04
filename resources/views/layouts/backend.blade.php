<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel CV</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-6.7.2/css/all.min.css') }}">

    <link rel="stylesheet" href="{{ asset('adminlte/adminlte-3.2.0/dist/css/adminlte.min.css') }}">

    <link rel="stylesheet" href="{{ asset('adminlte/adminlte-stylesheet/template.css') }}">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        {{-- 1. Navbar --}}
        <nav class="main-header navbar navbar-expand navbar-light navbar-light">
            @include('layouts.partials_backend.navbar_admin')
        </nav>

        {{-- 2. Sidebar --}}
        <aside class="main-sidebar sidebar-dark-danger">
            <div class="sidebar">
                @include('layouts.partials_backend.sidebar_admin')
            </div>
        </aside>

        {{-- 3. Content --}}
        <div class="content-wrapper">
            <div class="content pt-3 pb-3">
                <div class="container-fluid">
                    @yield('content')
                </div>
                {{-- container-fluid --}}
            </div>
            {{-- content --}}
        </div>
        {{-- content-wrapper --}}
    </div>
    {{-- wrapper --}}

    <script src="{{ asset('adminlte/adminlte-3.2.0/plugins/jquery/jquery.min.js') }}"></script>

    <script src="{{ asset('adminlte/adminlte-3.2.0/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('plugins/fontawesome-6.7.2/js/all.min.js') }}"></script>

    <script src="{{ asset('adminlte/adminlte-3.2.0/dist/js/adminlte.min.js') }}"></script>

    @stack('scripts')
</body>

</html>