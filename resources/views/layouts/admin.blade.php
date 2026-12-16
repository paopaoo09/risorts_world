<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    <link rel="icon" type="image/png" href="{{ asset('images/amaryllis-logo.png') }}">
    @vite(['resources/scss/app.scss', 'resources/js/main.js'])
    @stack('styles')
</head>

<body class="admin-body">
    <div class="admin-shell d-flex min-vh-100">
        <x-admin.sidebar />

        <div class="admin-main flex-grow-1">
            <x-admin.topbar />

            <main class="admin-content container-fluid p-3 p-lg-4">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
