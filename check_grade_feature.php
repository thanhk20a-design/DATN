<?php
/**
 * Script kiểm tra dữ liệu cho chức năng xem điểm
 */
$cwd = getcwd();
chdir(__DIR__);

// Load Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Grade;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Classroom;

echo "\n========================================\n";
echo "  KIỂM TRA DỮ LIỆU CHO CHỨC NĂNG XEM ĐIỂM\n";
echo "========================================\n\n";

// 1. Kiểm tra Users
$userCount = User::count();
echo "1️⃣ Users: {$userCount}\n";
if ($userCount == 0) {
    echo "   ⚠️  Cần tạo Users trước\n";
}

// 2. Kiểm tra Classrooms
$classCount = Classroom::count();
echo "2️⃣ Classrooms: {$classCount}\n";
if ($classCount == 0) {
    echo "   ⚠️  Cần tạo Classrooms trước\n";
}

// 3. Kiểm tra Students
$studentCount = Student::count();
echo "3️⃣ Students: {$studentCount}\n";
if ($studentCount == 0) {
    echo "   ⚠️  Cần tạo Students trước\n";
} else {
    $studentsWithUser = Student::whereNotNull('user_id')->count();
    echo "   ✓ Students có user_id: {$studentsWithUser}\n";
}

// 4. Kiểm tra Teachers
$teacherCount = Teacher::count();
echo "4️⃣ Teachers: {$teacherCount}\n";
if ($teacherCount == 0) {
    echo "   ⚠️  Cần tạo Teachers trước\n";
}

// 5. Kiểm tra Schedules
$scheduleCount = Schedule::count();
echo "5️⃣ Schedules: {$scheduleCount}\n";
if ($scheduleCount == 0) {
    echo "   ⚠️  Cần tạo Schedules trước\n";
}

// 6. Kiểm tra Grades
$gradeCount = Grade::count();
echo "6️⃣ Grades: {$gradeCount}\n";

if ($studentCount > 0 && $scheduleCount > 0 && $gradeCount == 0) {
    echo "\n📝 Tạo dữ liệu test grades...\n";
    
    $teacher = Teacher::first();
    if (!$teacher) {
        echo "   ⚠️  Không có teacher để gán\n";
    } else {
        $schedules = Schedule::limit(5)->get();
        $students = Student::limit(5)->get();
        
        $created = 0;
        foreach ($schedules as $schedule) {
            foreach ($students as $student) {
                Grade::create([
                    'schedule_id' => $schedule->id,
                    'student_id' => $student->id,
                    'teacher_id' => $teacher->id,
                    'class_id' => $schedule->class_id,
                    'score' => rand(50, 100) / 10,
                    'notes' => 'Test grade'
                ]);
                $created++;
            }
        }
        echo "   ✅ Tạo {$created} grades\n";
    }
}

// 7. Kiểm tra Student-Class relationship
echo "\n7️⃣ Kiểm tra Student-Class relationship:\n";
$studentsWithClass = Student::where(function ($query) {
    $query->whereNotNull('class_id')
          ->orWhereHas('classrooms');
})->count();
echo "   Students có class: {$studentsWithClass}\n";

if ($studentCount > 0 && $studentsWithClass == 0) {
    echo "\n   ⚠️  Cảnh báo: Không có student nào được gán vào lớp!\n";
    echo "   Để test chức năng xem điểm, cần gán students vào lớp.\n";
    echo "   SQL: UPDATE students SET class_id = 1 LIMIT 5;\n";
}

// 8. Kiểm tra dữ liệu test
if ($gradeCount > 0) {
    echo "\n8️⃣ Mẫu dữ liệu Grades:\n";
    Grade::with(['student', 'schedule', 'classroom'])
        ->limit(3)
        ->get()
        ->each(function ($grade, $i) {
            echo "   • Grade #{$grade->id}:\n";
            echo "     - Student: {$grade->student->full_name}\n";
            echo "     - Class: {$grade->classroom->name}\n";
            echo "     - Schedule: {$grade->schedule->schedule_date}\n";
            echo "     - Score: {$grade->score}/10\n";
        });
}

// 9. Hướng dẫn kiểm tra
echo "\n9️⃣ Hướng dẫn kiểm tra chức năng:\n";
echo "   1. Đăng nhập với tài khoản học viên\n";
echo "   2. Truy cập trang 'Xem Điểm' từ sidebar\n";
echo "   3. Xem danh sách lớp đang học\n";
echo "   4. Click vào một lớp để xem buổi học\n";
echo "   5. Click vào một buổi để xem điểm chi tiết\n\n";

echo "========================================\n";
echo "  KẾT THÚC KIỂM TRA\n";
echo "========================================\n\n";

chdir($cwd);
