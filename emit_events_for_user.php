<?php
require 'vendor/autoload.php';

use App\Models\Classroom;
use Carbon\Carbon;

// Khởi động Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = \Illuminate\Http\Request::capture()
);

echo "========== BULK CREATE SCHEDULES FOR MISSING CLASSES ==========\n\n";

// Lấy các lớp có start_date và number_of_sessions nhưng không có schedules
$classes = Classroom::where('status', 'active')
    ->whereNotNull('start_date')
    ->whereNotNull('number_of_sessions')
    ->where('start_date', '!=', '')
    ->where('number_of_sessions', '!=', 0)
    ->get();

$classesNeedingSchedules = [];

foreach ($classes as $class) {
    $scheduleCount = $class->schedules()->count();
    if ($scheduleCount == 0) {
        $classesNeedingSchedules[] = $class;
        echo "❌ Lớp {$class->name} (ID: {$class->id}) - Missing {$class->number_of_sessions} schedules\n";
    }
}

if (empty($classesNeedingSchedules)) {
    echo "✓ Tất cả các lớp đều có schedules\n";
} else {
    echo "\nNhập Y để tạo schedules cho các lớp này:\n";
    // Trong script tự động, ta sẽ tạo
    
    // Simulate user input
    $input = "Y";
    
    if (strtoupper($input) == 'Y') {
        echo "Đang tạo schedules...\n";
        
        foreach ($classesNeedingSchedules as $class) {
            $startDate = Carbon::parse($class->start_date);
            createSchedulesForClass($class, $startDate, $class->number_of_sessions);
            echo "  ✓ {$class->name}: {$class->number_of_sessions} buổi\n";
        }
        
        echo "\n✓ Hoàn tất!\n";
    }
}

function createSchedulesForClass(Classroom $class, Carbon $startDate, int $numSessions)
{
    $schedule = app(\App\Models\Schedule::class);
    
    for ($i = 0; $i < $numSessions; $i++) {
        $sessionDate = $startDate->copy()->addWeeks($i);
        
        $schedule::create([
            'class_id' => $class->id,
            'schedule_date' => $sessionDate,
            'start_time' => $class->start_time,
            'end_time' => $class->end_time,
            'room' => null,
            'notes' => null,
        ]);
    }
}
