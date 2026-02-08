@extends('layouts.auth')

@section('title', 'Đăng Ký')

@section('content')
    <div class="w-full max-w-md mx-auto">
        <div class="bg-white rounded-2xl shadow-2xl p-8 transform transition-all hover:scale-105">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-full mb-4 shadow-lg">
                    <span class="text-3xl">🎓</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Đăng Ký</h1>
                <p class="text-gray-600">Tạo tài khoản mới để bắt đầu</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Họ và tên -->
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Họ và Tên</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="material-icons text-gray-400">person</i>
                        </span>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Nguyễn Văn A">
                    </div>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="material-icons text-gray-400">mail</i>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="your@email.com">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mật khẩu -->
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="material-icons text-gray-400">lock</i>
                        </span>
                        <input type="password" name="password" required
                            class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Nhập mật khẩu">
                    </div>
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Xác nhận mật khẩu -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Xác nhận mật khẩu</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="material-icons text-gray-400">lock</i>
                        </span>
                        <input type="password" name="password_confirmation" required
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="xác nhận mật khẩu">
                    </div>
                </div>

                <!-- Submit Button (giống nút Đăng Nhập) -->
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl">
                    <span>Đăng Ký</span>
                    <i class="material-icons">arrow_forward</i>
                </button>
            </form>

            <!-- Link to Login -->
            <p class="text-center text-gray-600 text-sm mt-6">
                Đã có tài khoản?
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Đăng nhập ngay</a>
            </p>
        </div>
    </div>
@endsection