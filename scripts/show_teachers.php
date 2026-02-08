<?php
// Get teacher user accounts
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$teachers = \App\Models\User::where('role', 'giao_vien')->get();

echo "====== DANH SÁCH TÀI KHOẢN GIÁO VIÊN ======\n\n";

if ($teachers->isEmpty()) {
    echo "Không tìm thấy tài khoản giáo viên nào!\n";
} else {
    foreach ($teachers as $idx => $teacher) {
        echo ($idx + 1) . ". Tài Khoản Giáo Viên\n";
        echo "   ID: " . $teacher->id . "\n";
        echo "   Username: " . $teacher->username . "\n";
        echo "   Tên: " . $teacher->name . "\n";
        echo "   Email: " . ($teacher->email ?? 'N/A') . "\n";
        echo "   Phone: " . ($teacher->phone ?? 'N/A') . "\n";
        echo "   Role: " . $teacher->role . "\n";
        echo "   Ngày tạo: " . $teacher->created_at . "\n";
        echo "\n";
    }
}

echo "====== HƯỚNG DẦN ĐĂNG NHẬP ======\n";
echo "Truy cập: http://localhost:8000/login\n";
echo "Nhập username và password để đăng nhập\n";
echo "\nLưu ý: Mật khẩu được mã hóa, không thể hiển thị ngoài cơ sở dữ liệu.\n";
echo "Để đặt lại mật khẩu, dùng: php artisan tinker\n";
echo "Ở tinker: App\Models\User::find(ID)->update(['password' => Hash::make('new_password')])\n";
