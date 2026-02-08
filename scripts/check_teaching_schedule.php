<?php
// Comprehensive diagnostic for teaching-schedule rendering
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "====== KIỂM TRA TRANG LỊCH DẠY ======\n\n";

// 1. Check teacher/schedule data for gv1
echo "1. DỮ LIỆU GIÁO VIÊN GV1\n";
echo "─────────────────────────────────────\n";

$user = \App\Models\User::where('username', 'gv1')->first();
if (!$user) {
    echo "❌ User gv1 không tồn tại!\n";
    exit;
}

echo "✓ User: {$user->name} (ID: {$user->id})\n";

$teacher = \App\Models\Teacher::where('user_id', $user->id)->first();
if (!$teacher) {
    echo "❌ Teacher không tồn tại cho user này!\n";
    exit;
}

echo "✓ Teacher: ID {$teacher->id}, Full Name: {$teacher->full_name}\n";

$classIds = $teacher->classes()->pluck('classes.id')->toArray();
echo "✓ Class IDs: " . implode(', ', $classIds) . "\n";

$schedules = \App\Models\Schedule::with('classroom')->whereIn('class_id', $classIds)->get();
echo "✓ Schedules: {$schedules->count()}\n";

echo "\n2. SCHEDULE DETAILS\n";
echo "─────────────────────────────────────\n";

foreach ($schedules as $s) {
    echo "Schedule ID {$s->id}:\n";
    echo "  - Date: {$s->schedule_date}\n";
    echo "  - Time: {$s->start_time} - {$s->end_time}\n";
    echo "  - Room: {$s->room}\n";
    echo "  - Class: " . ($s->classroom ? $s->classroom->name : 'NULL') . "\n";
}

echo "\n3. API /teaching-schedule/events RESPONSE\n";
echo "─────────────────────────────────────\n";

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

echo "Event count: " . $events->count() . "\n";
if ($events->count() > 0) {
    echo "Sample event:\n";
    echo json_encode($events->first(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
}

echo "\n4. VIEW RENDERING CHECK\n";
echo "─────────────────────────────────────\n";

$viewFile = __DIR__ . '/../resources/views/teaching-schedule/index.blade.php';
$content = file_get_contents($viewFile);

if (strpos($content, '<div id="calendar"></div>') !== false) {
    echo "✓ Calendar div found\n";
} else {
    echo "❌ Calendar div NOT found!\n";
}

if (strpos($content, "@push('css')") !== false) {
    echo "✓ @push('css') found\n";
} else {
    echo "❌ @push('css') NOT found!\n";
}

if (strpos($content, "@push('js')") !== false) {
    echo "✓ @push('js') found\n";
} else {
    echo "❌ @push('js') NOT found!\n";
}

if (strpos($content, 'fullcalendar@5.11.3') !== false) {
    echo "✓ FullCalendar v5.11.3 URL found\n";
} else {
    echo "❌ FullCalendar v5.11.3 URL NOT found!\n";
}

if (strpos($content, 'new FullCalendar.Calendar') !== false) {
    echo "✓ FullCalendar initialization code found\n";
} else {
    echo "❌ FullCalendar initialization code NOT found!\n";
}

if (strpos($content, 'console.log') !== false) {
    echo "✓ Console logs found\n";
} else {
    echo "❌ Console logs NOT found!\n";
}

echo "\n5. LAYOUT CHECK\n";
echo "─────────────────────────────────────\n";

$layoutFile = __DIR__ . '/../resources/views/components/layout.blade.php';
$layoutContent = file_get_contents($layoutFile);

if (strpos($layoutContent, "@stack('css')") !== false) {
    echo "✓ @stack('css') found in layout\n";
} else {
    echo "❌ @stack('css') NOT found in layout!\n";
}

if (strpos($layoutContent, "@stack('js')") !== false) {
    echo "✓ @stack('js') found in layout\n";
} else {
    echo "❌ @stack('js') NOT found in layout!\n";
}

echo "\n====== KIỂM TRA HOÀN TẤT ======\n";
echo "Nếu tất cả ✓, thì calendar sẽ render khi truy cập trang.\n";
echo "Hãy mở DevTools (F12) → Console và kiểm tra logs.\n";
