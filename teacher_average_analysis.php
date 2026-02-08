<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Grade;

echo "\n===== PHÂN TÍCH CƠ CHẾ TÍNH ĐIỂM TRUNG BÌNH CỦA GIÁO VIÊN =====\n\n";

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .section { margin: 20px 0; padding: 15px; background: #f5f5f5; border-left: 4px solid #0066cc; }
        .issue { background: #fff3cd; border-left-color: #ff9800; }
        .solution { background: #d1ecf1; border-left-color: #0066cc; }
        .code { background: #f4f4f4; padding: 10px; font-family: monospace; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        th { background: #f2f2f2; }
        .bad { color: #d32f2f; font-weight: bold; }
        .good { color: #388e3c; font-weight: bold; }
    </style>
</head>
<body>

<h1>🔍 Kiểm Tra Cơ Chế Tính Điểm Trung Bình Của Báo Cáo Giáo Viên</h1>

<div class="section">
    <h2>📌 Vấn đề Phát Hiện</h2>
    <p><strong>Hàm hiện tại:</strong> <code>getTeacherAverageGrade()</code></p>
</div>

<div class="section issue">
    <h2>❌ CÓ VẤN ĐỀ: Cách Tính Trung Bình Không Công Bằng</h2>
    <h3>Code hiện tại (sai):</h3>
    <div class="code">
private function getTeacherAverageGrade($teacherId)
{
    // Lấy điểm trung bình của từng lớp
    $classAverages = Grade::where('teacher_id', $teacherId)
        ->selectRaw('class_id, AVG(score) as class_avg')
        ->groupBy('class_id')
        ->get();
    
    // Tính trung bình cộng của các lớp ← BẢO LỖI!
    if ($classAverages->isEmpty()) {
        return null;
    }
    
    return $classAverages->avg('class_avg');
}
    </div>
    
    <h3>⚠️ Vấn đề:</h3>
    <p>Cách làm này <strong class="bad">không công bằng</strong> khi số lượng điểm giữa các lớp không bằng nhau:</p>
    
    <table>
        <tr>
            <th>Lớp</th>
            <th>Số Điểm</th>
            <th>Điểm TB</th>
        </tr>
        <tr>
            <td>Lớp A</td>
            <td>1 điểm</td>
            <td>9.0</td>
        </tr>
        <tr>
            <td>Lớp B</td>
            <td>9 điểm</td>
            <td>5.0</td>
        </tr>
    </table>
    
    <p><strong>Cách Tính Hiện Tại (SAI):</strong></p>
    <div class="code">
(9.0 + 5.0) / 2 = 7.0 ← SAI! Không cân nhân số lượng điểm
    </div>
    
    <p><strong>Cách Tính Đúng (ĐÚNG):</strong></p>
    <div class="code">
(9 + 5×9) / 10 = 54 / 10 = 5.4 ← ĐÚNG! Tính tất cả 10 điểm
    </div>
    
    <p><strong>Sai Lệch:</strong> 7.0 - 5.4 = <strong class="bad">1.6 điểm (28% sai lệch)</strong></p>
</div>

<div class="section solution">
    <h2>✅ GIẢI PHÁP: Tính Trung Bình Trực Tiếp Từ Tất Cả Điểm</h2>
    <h3>Code sửa (đúng):</h3>
    <div class="code">
private function getTeacherAverageGrade($teacherId)
{
    // Lấy trung bình trực tiếp từ TẤT CẢ điểm
    $averageScore = Grade::where('teacher_id', $teacherId)
        ->avg('score');
    
    return $averageScore;
}
    </div>
    
    <h3>✨ Lợi ích:</h3>
    <ul>
        <li>✅ <strong class="good">Công bằng:</strong> Mỗi điểm có trọng số bằng nhau</li>
        <li>✅ <strong class="good">Chính xác:</strong> Không bị ảnh hưởng bởi số lượng lớp</li>
        <li>✅ <strong class="good">Đơn giản:</strong> Ít code, dễ hiểu</li>
        <li>✅ <strong class="good">Nhanh:</strong> Chỉ 1 query thay vì N queries + groupBy</li>
        <li>✅ <strong class="good">Consistent:</strong> Trùng với cách tính ở hàm getStatistics()</li>
    </ul>
</div>

<div class="section issue">
    <h2>❌ VẤN ĐỀ 2: getTotalStudents() - Distinct Không Hoạt Động Đúng</h2>
    <h3>Code hiện tại (sai):</h3>
    <div class="code">
private function getTotalStudents($teacherId)
{
    return DB::table('students')
        ->join('student_classroom', 'students.id', '=', 'student_classroom.student_id')
        ->join('class_teacher', 'student_classroom.class_id', '=', 'class_teacher.class_id')
        ->where('class_teacher.teacher_id', $teacherId)
        ->distinct('students.id')  ← KHÔNG HOẠT ĐỘNG ĐÚNG!
        ->count();
}
    </div>
    
    <h3>⚠️ Vấn đề:</h3>
    <p>Hàm <code>distinct('students.id')</code> không hỗ trợ cho column cụ thể trong hầu hết database engines</p>
    <p>Kếtquả có thể bị <strong class="bad">trùng lặp sinh viên</strong> nếu họ ở nhiều lớp</p>
</div>

<div class="section solution">
    <h2>✅ GIẢI PHÁP 2: Dùng distinct() Không Có Argument</h2>
    <h3>Code sửa (đúng):</h3>
    <div class="code">
private function getTotalStudents($teacherId)
{
    return DB::table('students')
        ->join('student_classroom', 'students.id', '=', 'student_classroom.student_id')
        ->join('class_teacher', 'student_classroom.class_id', '=', 'class_teacher.class_id')
        ->where('class_teacher.teacher_id', $teacherId)
        ->select('students.id')  ← Chỉ select id để distinct
        ->distinct()  ← Generic distinct, không có argument
        ->count();
}
    </div>
</div>

<div class="section">
    <h2>📊 Dữ Liệu Hiện Tại</h2>
    <p>Tổng số grades trong database: <?php echo Grade::count(); ?></p>
    <p>Tổng số teachers: <?php echo DB::table('teachers')->count(); ?></p>
    <p>Tổng số classrooms: <?php echo DB::table('classrooms')->count(); ?></p>
    <p>Tổng số students: <?php echo DB::table('students')->count(); ?></p>
</div>

<div class="section solution">
    <h2>💡 Khuyến nghị</h2>
    <ol>
        <li>🔧 Sửa hàm <code>getTeacherAverageGrade()</code> để tính trực tiếp từ tất cả điểm</li>
        <li>🔧 Sửa hàm <code>getTotalStudents()</code> để dùng <code>distinct()</code> đúng cách</li>
        <li>✅ Thêm test case để đảm bảo cách tính luôn chính xác</li>
    </ol>
</div>

</body>
</html>
<?php
