<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;
use App\Models\Schedule;

$userId = $argv[1] ?? null;
if (!$userId) {
    echo "Usage: php emit_events_for_user.php <user_id>\n";
    exit(1);
}

$teacher = Teacher::where('user_id', $userId)->first();
if (!$teacher) {
    echo json_encode(['error' => 'no_teacher'], JSON_PRETTY_PRINT);
    exit;
}

$classIds = $teacher->classes()->pluck('classes.id')->toArray();
$schedules = Schedule::with('classroom')->whereIn('class_id', $classIds)->get();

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

echo $events->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
