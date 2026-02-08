<?php
require_once 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Students: " . DB::table('students')->count() . "\n";
echo "Schedules: " . DB::table('schedules')->count() . "\n";
echo "Classrooms: " . DB::table('classrooms')->count() . "\n";
echo "Grades: " . DB::table('grades')->count() . "\n";
