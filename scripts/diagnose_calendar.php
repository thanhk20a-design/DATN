<?php
// Diagnostic script for checking calendar rendering issues
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "====== KIỂM TRA DATABASE & LOGIC ======\n\n";

// 1. Check tables and data
echo "1. DATABASE TABLES\n";
echo "─────────────────────────────────────\n";

$tables = [
    'users' => \App\Models\User::class,
    'teachers' => \App\Models\Teacher::class,
    'classes' => \App\Models\Classroom::class,
    'schedules' => \App\Models\Schedule::class,
    'class_teacher' => null,  // Pivot table
];

foreach ($tables as $table => $model) {
    if ($model) {
        $count = $model::count();
        echo "✓ {$table}: {$count} records\n";
    } else {
        $count = \DB::table($table)->count();
        echo "✓ {$table} (pivot): {$count} records\n";
    }
}

echo "\n2. TEACHER - USER RELATIONSHIP\n";
echo "─────────────────────────────────────\n";

$teachers = \App\Models\Teacher::all();
if ($teachers->isEmpty()) {
    echo "❌ Không có teacher nào!\n";
} else {
    foreach ($teachers as $t) {
        $user = $t->user;
        echo "Teacher ID {$t->id}: {$t->full_name}\n";
        echo "  - User ID: " . ($user ? $user->id : 'NULL') . "\n";
        echo "  - User Name: " . ($user ? $user->name : 'NULL') . "\n";
        echo "  - Classes: " . $t->classes()->count() . "\n";
        
        // Check class-teacher data
        $classIds = $t->classes()->pluck('classes.id')->toArray();
        if (!empty($classIds)) {
            echo "    Class IDs: " . implode(', ', $classIds) . "\n";
            
            // Check schedules for these classes
            $scheduleCount = \App\Models\Schedule::whereIn('class_id', $classIds)->count();
            echo "    Schedules: {$scheduleCount}\n";
        }
    }
}

echo "\n3. CLASSROOM DATA\n";
echo "─────────────────────────────────────\n";

$classes = \App\Models\Classroom::all();
if ($classes->isEmpty()) {
    echo "❌ Không có class nào!\n";
} else {
    foreach ($classes as $c) {
        echo "Class ID {$c->id}: {$c->name}\n";
        echo "  - teacher_id: " . ($c->teacher_id ?? 'NULL') . "\n";
        echo "  - Schedules: " . $c->schedules()->count() . "\n";
        echo "  - Teachers (pivot): " . $c->teachers()->count() . "\n";
    }
}

echo "\n4. SCHEDULE DATA\n";
echo "─────────────────────────────────────\n";

$schedules = \App\Models\Schedule::with('classroom')->get();
if ($schedules->isEmpty()) {
    echo "❌ Không có schedule nào!\n";
} else {
    foreach ($schedules as $s) {
        echo "Schedule ID {$s->id}\n";
        echo "  - Class: " . ($s->classroom ? $s->classroom->name : 'NULL') . "\n";
        echo "  - Date: {$s->schedule_date}\n";
        echo "  - Time: {$s->start_time} - {$s->end_time}\n";
        echo "  - Room: {$s->room}\n";
    }
}

echo "\n5. EVENTS API TEST (USER gv1 - ID 2)\n";
echo "─────────────────────────────────────\n";

$user = \App\Models\User::find(2);
if (!$user) {
    echo "❌ User ID 2 không tồn tại!\n";
} else {
    echo "✓ Found user: {$user->name} ({$user->username})\n";
    
    $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();
    if (!$teacher) {
        echo "❌ User không có Teacher record!\n";
    } else {
        echo "✓ Teacher ID: {$teacher->id}\n";
        
        $classIds = $teacher->classes()->pluck('classes.id')->toArray();
        echo "✓ Class IDs: " . implode(', ', $classIds) . "\n";
        
        $schedules = \App\Models\Schedule::with('classroom')->whereIn('class_id', $classIds)->get();
        echo "✓ Schedules: " . $schedules->count() . "\n";
        
        if ($schedules->count() > 0) {
            echo "\nEvents JSON:\n";
            $events = $schedules->map(function ($sch) {
                $start = \Carbon\Carbon::parse($sch->schedule_date->toDateString() . ' ' . $sch->start_time)->toIso8601String();
                $end = \Carbon\Carbon::parse($sch->schedule_date->toDateString() . ' ' . $sch->end_time)->toIso8601String();
                return [
                    'id' => $sch->id,
                    'title' => $sch->classroom ? $sch->classroom->name : 'Lịch',
                    'start' => $start,
                    'end' => $end,
                    'extendedProps' => [
                        'room' => $sch->room,
                        'notes' => $sch->notes,
                    ],
                ];
            })->values();
            
            echo json_encode($events, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
        }
    }
}

echo "\n====== KIỂM TRA HOÀN TẤT ======\n";
