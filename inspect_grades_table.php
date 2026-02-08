<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Grade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "\n===== KIỂM TRA BẢNG GRADES =====\n\n";

// Kiểm tra cấu trúc bảng
echo "1. CẤU TRÚC BẢNG GRADES:\n";
echo "─────────────────────────\n";

$columns = Schema::getColumnListing('grades');
echo "Các cột trong bảng: " . implode(", ", $columns) . "\n\n";

// Kiểm tra số lượng records
echo "2. SỐ LƯỢNG RECORDS:\n";
echo "─────────────────────────\n";
$count = Grade::count();
echo "Tổng số grades: {$count}\n\n";

if ($count > 0) {
    // Hiển thị một vài samples
    echo "3. MẪU DỮ LIỆU (10 records đầu tiên):\n";
    echo "─────────────────────────\n";
    
    $samples = Grade::limit(10)->get();
    foreach ($samples as $grade) {
        echo sprintf(
            "  ID: %d | Student: %d | Schedule: %d | Teacher: %d | Class: %d | Score: %s\n",
            $grade->id,
            $grade->student_id,
            $grade->schedule_id,
            $grade->teacher_id,
            $grade->class_id,
            $grade->score ?? 'NULL'
        );
    }
    
    // Phân tích theo teacher
    echo "\n4. PHÂN TÍCH THEO GIÁO VIÊN:\n";
    echo "─────────────────────────\n";
    
    $gradesByTeacher = Grade::selectRaw('teacher_id, COUNT(*) as count, AVG(score) as avg_score')
        ->groupBy('teacher_id')
        ->get();
    
    foreach ($gradesByTeacher as $stat) {
        echo "  Teacher ID: {$stat->teacher_id} | Count: {$stat->count} | Avg: " . number_format($stat->avg_score, 2) . "\n";
    }
} else {
    echo "⚠️ Bảng grades hiện tại trống!\n\n";
    
    // Kiểm tra bảng schedules
    echo "3. KIỂM TRA BẢNG SCHEDULES:\n";
    echo "─────────────────────────\n";
    $scheduleCount = DB::table('schedules')->count();
    echo "Số lượng schedules: {$scheduleCount}\n\n";
    
    if ($scheduleCount > 0) {
        echo "4. MẪU SCHEDULES:\n";
        echo "─────────────────────────\n";
        $samples = DB::table('schedules')->limit(5)->get();
        foreach ($samples as $schedule) {
            echo sprintf(
                "  ID: %d | Class: %d | Teacher: %d | Date: %s\n",
                $schedule->id,
                $schedule->class_id,
                $schedule->teacher_id,
                $schedule->schedule_date
            );
        }
    }
}

?>
