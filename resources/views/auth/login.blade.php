@extends('layouts.auth')

@section('title', 'Đăng Nhập')

@section('content')
    <div class="bg-white rounded-2xl shadow-2xl p-8 transform transition-all hover:scale-105">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-full mb-4 shadow-lg">
                <span class="text-3xl">🎓</span>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Đăng Nhập</h1>
            <p class="text-gray-600">Chào mừng trở lại hệ thống quản lý</p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email or Username -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email hoặc Tên đăng nhập</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <i class="material-icons text-gray-400">mail</i>
                    </span>
                    <input type="text" id="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Email hoặc tên đăng nhập">
                </div>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <i class="material-icons text-gray-400">lock</i>
                    </span>
                    <input type="password" id="password" name="password" required
                        class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="••••••••">
                    <button type="button" id="togglePassword"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i class="material-icons" id="togglePasswordIcon">visibility</i>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember & Forgot -->
            <div class="flex items-center justify-between mb-6 text-sm">
                <label class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="mr-2">
                    <span class="text-gray-600">Nhớ mật khẩu</span>
                </label>
                <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Quên mật khẩu?</a>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition flex items-center justify-center space-x-2">
                <span>Đăng Nhập</span>
                <i class="material-icons">arrow_forward</i>
            </button>
        </form>

        <!-- Link to Register -->
        <p class="text-center text-gray-600 text-sm mt-6">
            Chưa có tài khoản?
            <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Đăng ký ngay</a>
        </p>
    </div>

    <script>
        // ==========================================
        // HỆ THỐNG NHỚ MẬT KHẨU
        // ==========================================
        
        const emailInput = document.getElementById('email');
        const rememberCheckbox = document.getElementById('remember');
        const STORAGE_KEY = 'login_email';
        const REMEMBER_KEY = 'remember_checked';

        // Load saved email on page load
        window.addEventListener('load', function() {
            const savedEmail = localStorage.getItem(STORAGE_KEY);
            const wasRemembered = localStorage.getItem(REMEMBER_KEY) === 'true';
            
            if (savedEmail) {
                emailInput.value = savedEmail;
                rememberCheckbox.checked = wasRemembered;
            }
        });

        // Save email when form is submitted
        document.querySelector('form').addEventListener('submit', function() {
            if (rememberCheckbox.checked) {
                localStorage.setItem(STORAGE_KEY, emailInput.value);
                localStorage.setItem(REMEMBER_KEY, 'true');
            } else {
                localStorage.removeItem(STORAGE_KEY);
                localStorage.removeItem(REMEMBER_KEY);
            }
        });

        // ==========================================
        // HỆ THỐNG HIỂN THỊ/ẨN MẬT KHẨU
        // ==========================================

        const passwordInput = document.getElementById('password');
        const togglePasswordBtn = document.getElementById('togglePassword');
        const togglePasswordIcon = document.getElementById('togglePasswordIcon');

        togglePasswordBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                togglePasswordIcon.textContent = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                togglePasswordIcon.textContent = 'visibility';
            }
        });
    </script>
@endsection