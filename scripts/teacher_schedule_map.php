<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;

$teachers = Teacher::with('classes')->get();
$out = [];
foreach ($teachers as $t) {
    $classIds = $t->classes->pluck('id')->toArray();
    $classNames = $t->classes->pluck('name')->toArray();
    $scheduleCounts = Schedule::whereIn('class_id', $classIds)->groupBy('class_id')->select('class_id', DB::raw('count(*) as cnt'))->get()->keyBy('class_id')->toArray();
    $out[] = [
        'teacher_id' => $t->id,
        'teacher_name' => $t->full_name,
        'user_id' => $t->user_id,
        'classes' => array_map(function($id, $name) use ($scheduleCounts) {
            return [
                'class_id' => $id,
                'class_name' => $name,
                'schedules' => isset($scheduleCounts[$id]) ? (int)$scheduleCounts[$id]['cnt'] : 0,
            ];
        }, $classIds, $classNames),
    ];
}

echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
