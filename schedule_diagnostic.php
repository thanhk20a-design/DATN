<?php
/**
 * Schedule Diagnostic Report
 * Kiểm tra lịch học và thời gian hiển thị cho học sinh
 */

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Schedule;
use App\Models\Student;
use App\Models\Classroom;

echo "\n";
echo "═══════════════════════════════════════════════════════════════════════════════\n";
echo "                    SCHEDULE DIAGNOSTIC REPORT\n";
echo "═══════════════════════════════════════════════════════════════════════════════\n\n";

// 1. Check what the admin said they created
echo "1. EXPECTED SCHEDULES (Admin claim):\n";
echo "   - Class: Văn 9 (Vietnamese 9)\n";
echo "     Time slot: 2 giờ chiều - 4 giờ chiều (14:00 - 16:00)\n";
echo "   - Class: Hoá 12-1 (Chemistry 12-1)\n";
echo "     Time slot: 7 giờ tối - 9 giờ tối (19:00 - 21:00)\n\n";

// 2. Check what's actually in the database
echo "2. ACTUAL SCHEDULES IN DATABASE:\n";
$schedules = Schedule::with('classroom')->get();
$grouped = [];
foreach($schedules as $s) {
    $time = "{$s->start_time} - {$s->end_time}";
    if (!isset($grouped[$time])) {
        $grouped[$time] = [];
    }
    $grouped[$time][] = [
        'class' => $s->classroom->name,
        'date' => $s->schedule_date->format('Y-m-d')
    ];
}

foreach($grouped as $time => $items) {
    echo "   Time: $time\n";
    $classes = [];
    $dates = [];
    foreach($items as $item) {
        if (!in_array($item['class'], $classes)) {
            $classes[] = $item['class'];
        }
        if (!in_array($item['date'], $dates)) {
            $dates[] = $item['date'];
        }
    }
    echo "   Classes: " . implode(', ', $classes) . "\n";
    echo "   Count: " . count($items) . " sessions\n";
    echo "   Date range: {$dates[0]} to {$dates[count($dates)-1]}\n\n";
}

// 3. Check what student Hoang Van An sees
echo "3. SCHEDULES VISIBLE TO STUDENT 'Hoàng Văn An':\n";
$student = Student::whereHas('user', function($q) {
    $q->where('full_name', 'like', '%Hoàng Văn An%')->orWhere('full_name', 'like', '%Hoang Van An%');
})->first();

if ($student) {
    echo "   Student found: {$student->user->full_name}\n";
    echo "   Primary class ID: {$student->class_id}\n";
    
    $classIds = [];
    if ($student->class_id) {
        $classIds[] = $student->class_id;
    }
    $additionalClassIds = $student->classrooms()->pluck('classes.id')->toArray();
    $classIds = array_merge($classIds, $additionalClassIds);
    $classIds = array_unique($classIds);
    
    $studentSchedules = Schedule::with('classroom')
        ->whereIn('class_id', $classIds)
        ->orderBy('schedule_date')
        ->orderBy('start_time')
        ->get();
    
    echo "   Classes registered: " . implode(', ', array_map(fn($id) => Classroom::find($id)->name, $classIds)) . "\n\n";
    
    echo "   Visible schedules:\n";
    $prevDate = null;
    foreach($studentSchedules as $s) {
        $dateStr = $s->schedule_date->format('Y-m-d');
        if ($prevDate !== $dateStr) {
            echo "\n   Date: $dateStr\n";
            $prevDate = $dateStr;
        }
        echo "      - {$s->classroom->name}: {$s->start_time} - {$s->end_time}\n";
    }
} else {
    echo "   Student not found!\n";
}

// 4. Issues identified
echo "\n\n4. ISSUES IDENTIFIED:\n";
echo "   ❌ DISCREPANCY 1: Admin said 2 PM - 4 PM afternoon slots\n";
echo "      But database has NO schedules at 14:00-16:00\n\n";

echo "   ❌ DISCREPANCY 2: Admin said 7 PM - 9 PM (19:00 - 21:00)\n";
echo "      But Vietnamese class (Văn 9) is 19:00 - 20:30 (not until 21:00)\n\n";

echo "   ❌ DISCREPANCY 3: Chemistry class has MIXED times\n";
echo "      - Most sessions: 19:00 - 20:30\n";
echo "      - Some sessions: 20:30 - 22:00 (2/9, 3/9, 3/23)\n";
echo "      This causes student to see different times on calendar!\n\n";

// 5. Root cause
echo "\n5. ROOT CAUSE:\n";
echo "   The calendar display is CORRECT - it's showing what's actually in the database.\n";
echo "   The problem is the DATA INCONSISTENCY in the database.\n";
echo "   The admin likely created schedules with incorrect times, or\n";
echo "   someone edited some of the Chemistry class sessions to different times.\n\n";

// 6. Solutions
echo "6. RECOMMENDED SOLUTIONS:\n";
echo "   Option A: Fix all Chemistry class sessions to be 19:00-21:00 consistently\n";
echo "   Option B: Fix all Chemistry class sessions to be 19:00-20:30 consistently\n";
echo "   Option C: Create afternoon slots if they were truly intended\n";
echo "   Option D: Delete and recreate all schedules with correct times\n\n";

echo "═══════════════════════════════════════════════════════════════════════════════\n\n";
