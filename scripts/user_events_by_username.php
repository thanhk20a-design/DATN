<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Teacher;
use App\Models\Schedule;

$username = $argv[1] ?? null;
if (!$username) {
    echo "Usage: php user_events_by_username.php <username>\n";
    exit(1);
}

$user = User::where('username', $username)->first();
if (!$user) {
    echo json_encode(['error' => 'no_user']);
    exit;
}

$teacher = Teacher::where('user_id', $user->id)->first();
$out = ['user' => $user->only(['id','name','username','role','email'])];
$out['teacher'] = $teacher ? $teacher->only(['id','user_id','full_name']) : null;

$events = [];
if ($teacher) {
    $classIds = $teacher->classes()->pluck('classes.id')->toArray();
    $schedules = Schedule::with('classroom')->whereIn('class_id', $classIds)->get();
    $events = $schedules->map(function($sch){
        return ['id'=>$sch->id,'class'=>$sch->classroom? $sch->classroom->name : null,'date'=>$sch->schedule_date->toDateString(),'start'=>$sch->start_time,'end'=>$sch->end_time];
    })->toArray();
}
$out['events'] = $events;

echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
