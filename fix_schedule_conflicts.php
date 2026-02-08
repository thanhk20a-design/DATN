<?php

// Script kiểm tra và sửa dữ liệu xung đột trong database

require_once __DIR__ . '/bootstrap/app.php';

use App\Models\Schedule;
use App\Models\Classroom;
use Illuminate\Support\Facades\DB;

echo "=== KIỂM TRA VÀ SỬA DỮ LIỆU XUNG ĐỘT ===\n\n";

// 1. Lấy tất cả schedule
$schedules = Schedule::with('classroom')->get();

echo "Tổng số lịch học: " . $schedules->count() . "\n\n";

// 2. Group theo ngày
$byDate = $schedules->groupBy(function($s) {
    return $s->schedule_date->format('Y-m-d');
});

$fixedCount = 0;
$errorCount = 0;

foreach ($byDate as $date => $daySchedules) {
    if ($daySchedules->count() <= 1) continue;
    
    echo "📅 Ngày: $date - Số lớp: " . $daySchedules->count() . "\n";
    
    // Kiểm tra xem có 2 lớp cùng giờ không
    $timeGroups = $daySchedules->groupBy(function($s) {
        return $s->start_time . '|' . $s->end_time;
    });
    
    foreach ($timeGroups as $timeKey => $sameTimeSchedules) {
        if ($sameTimeSchedules->count() > 1) {
            echo "  ⚠️ Lỗi: " . $sameTimeSchedules->count() . " lớp cùng giờ ($timeKey)\n";
            
            foreach ($sameTimeSchedules as $schedule) {
                echo "    - {$schedule->classroom->name} (ID: {$schedule->id}) - Phòng {$schedule->room}\n";
            }
            
            // Sửa lỗi: Gán lại giờ khác nhau
            $times = [];
            foreach ($sameTimeSchedules as $index => $schedule) {
                if ($index === 0) {
                    // Giữ lại cái đầu
                    $times[] = [$schedule->start_time, $schedule->end_time];
                } else {
                    // Cái khác dịch lùi 30 phút
                    $startMinutes = (int)explode(':', $schedule->start_time)[0] * 60 + (int)explode(':', $schedule->start_time)[1];
                    $startMinutes -= 30;
                    
                    if ($startMinutes < 0) {
                        // Nếu dịch lùi hơi 30 phút mà âm, thay vào dịch tiến
                        $startMinutes = (int)explode(':', $schedule->start_time)[0] * 60 + (int)explode(':', $schedule->start_time)[1] + 30;
                    }
                    
                    $newStartHour = intdiv($startMinutes, 60);
                    $newStartMin = $startMinutes % 60;
                    
                    $endMinutes = $startMinutes + 90; // 1.5 tiếng
                    $newEndHour = intdiv($endMinutes, 60);
                    $newEndMin = $endMinutes % 60;
                    
                    $newStartTime = sprintf('%02d:%02d:00', $newStartHour, $newStartMin);
                    $newEndTime = sprintf('%02d:%02d:00', $newEndHour, $newEndMin);
                    
                    // Cập nhật schedule
                    $schedule->update([
                        'start_time' => $newStartTime,
                        'end_time' => $newEndTime,
                    ]);
                    
                    echo "    ✅ Sửa: {$schedule->classroom->name} -> $newStartTime - $newEndTime\n";
                    $fixedCount++;
                }
            }
            
            echo "\n";
            $errorCount++;
        }
    }
}

echo "\n=== KẾT QUẢ ===\n";
echo "Số lỗi xung đột tìm thấy: $errorCount\n";
echo "Số lịch học được sửa: $fixedCount\n";

if ($errorCount === 0) {
    echo "\n✓ Không tìm thấy lỗi xung đột nào!\n";
}
