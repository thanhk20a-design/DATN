<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check all schedules
$schedules = App\Models\Schedule::with('classroom')->get();

echo "Total Schedules: " . count($schedules) . "\n\n";

foreach($schedules as $s) {
    echo "ID: {$s->id}, Class: {$s->classroom->name}, Date: {$s->schedule_date}, Start: {$s->start_time}, End: {$s->end_time}\n";
}

// Check for afternoon classes (2-4 PM would be 14:00-16:00)
echo "\n\n=== All schedules grouped by time range ===\n";
$grouped = [];
foreach($schedules as $s) {
    $time = "{$s->start_time} - {$s->end_time}";
    if (!isset($grouped[$time])) {
        $grouped[$time] = [];
    }
    $grouped[$time][] = $s;
}

foreach($grouped as $time => $items) {
    echo "\n$time: " . count($items) . " sessions\n";
    foreach($items as $s) {
        echo "  - {$s->classroom->name}: {$s->schedule_date}\n";
    }
}

echo "\n\n=== Check if there's an afternoon time slot (14:00-16:00 or 2PM-4PM) ===\n";
$afternoonSchedules = App\Models\Schedule::where('start_time', 'like', '14:%')
    ->orWhere('start_time', '=', '14:00:00')
    ->get();
echo "Count: " . count($afternoonSchedules) . "\n";
if ($afternoonSchedules->count() > 0) {
    foreach($afternoonSchedules as $s) {
        echo "Found: {$s->classroom->name}, {$s->schedule_date}, {$s->start_time}-{$s->end_time}\n";
    }
}
