<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;

$result = [];

// Teachers with and without user_id
$teachers = Teacher::select('id','user_id','full_name')->get()->toArray();
$result['teachers'] = $teachers;
$result['teachers_without_user'] = Teacher::whereNull('user_id')->count();
$result['teachers_with_user'] = Teacher::whereNotNull('user_id')->count();

// Classes with teacher_id null but have pivot entries
$classes_with_pivot = DB::table('class_teacher')
    ->select('class_id', DB::raw('GROUP_CONCAT(teacher_id) as teacher_ids'))
    ->groupBy('class_id')
    ->get()
    ->map(function($r){ return ['class_id' => $r->class_id, 'teacher_ids' => explode(',', $r->teacher_ids)]; })
    ->toArray();

$classes = Classroom::select('id','name','teacher_id')->get()->keyBy('id')->toArray();
$classes_with_pivot_and_no_teacher = [];
foreach ($classes_with_pivot as $c) {
    $cid = $c['class_id'];
    if (isset($classes[$cid]) && empty($classes[$cid]['teacher_id'])) {
        $classes_with_pivot_and_no_teacher[] = ['class_id' => $cid, 'class_name' => $classes[$cid]['name'], 'pivot_teacher_ids' => $c['teacher_ids']];
    }
}

$result['classes_with_pivot_and_no_teacher'] = $classes_with_pivot_and_no_teacher;

// Schedules per class
$schedules_summary = Schedule::select('class_id', DB::raw('COUNT(*) as cnt'))
    ->groupBy('class_id')
    ->get()
    ->toArray();

$result['schedules_summary'] = $schedules_summary;

// Output JSON
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
