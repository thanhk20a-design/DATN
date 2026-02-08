<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hệ thống quản lý trung tâm học thêm')</title>

    <!-- CSS Argon Dashboard -->
    <link href="{{ asset('assets/css/argon-dashboard.css') }}" rel="stylesheet" />
    
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet" />

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    @yield('styles')
</head>

<body class="g-sidenav-show bg-gray-200">

    <!-- Sidebar -->
    <x-navbars.sidebar activePage="{{ $activePage ?? 'dashboard' }}" />

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <x-navbars.navs.auth titlePage="{{ $titlePage ?? 'Dashboard' }}" />

        <!-- Nội dung chính -->
        <div class="container-fluid py-4">
            @yield('content')
        </div>

        <!-- Footer -->
        <x-footers.auth />
    </main>

    <!-- Scripts -->
    @yield('scripts')
</body>

</html>