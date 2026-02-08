<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hệ thống quản lý trung tâm học thêm')</title>

    <!-- Argon Dashboard CSS -->
    <link href="{{ asset('assets/css/argon-dashboard.css') }}" rel="stylesheet" />

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Tailwind CSS (nếu bạn dùng Tailwind) -->
    <script src="https://cdn.tailwindcss.com"></script>

    @yield('styles')
</head>

<body
    class="bg-gradient-to-br from-blue-600 via-indigo-500 to-purple-600 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md z-10">
        @yield('content')
    </div>

    <!-- Animation nền nhẹ (tùy chọn) -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white opacity-10 rounded-full -mr-48 -mt-48 animate-pulse">
        </div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-white opacity-10 rounded-full -ml-48 -mb-48 animate-pulse">
        </div>
    </div>

    @yield('scripts')
</body>

</html>