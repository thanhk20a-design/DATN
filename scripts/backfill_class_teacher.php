<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$rows = DB::table('class_teacher')
    ->select('class_id', DB::raw('MIN(teacher_id) as teacher_id'))
    ->groupBy('class_id')
    ->get();

$count = 0;
foreach ($rows as $r) {
    $exists = DB::table('classes')->where('id', $r->class_id)->value('teacher_id');
    if (is_null($exists)) {
        DB::table('classes')->where('id', $r->class_id)->update(['teacher_id' => $r->teacher_id]);
        $count++;
    }
}

echo "Backfilled teacher_id for {$count} classes\n";
