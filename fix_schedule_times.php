#!/usr/bin/env php
<?php
/**
 * Fix Schedule Times - Normalize inconsistent schedule times
 * Usage: php fix_schedule_times.php [option]
 * 
 * Options:
 *   1 = Set all Chemistry (Hoá 12-1) to 19:00-21:00
 *   2 = Set all Chemistry (Hoá 12-1) to 19:00-20:30  
 *   3 = Set all Vietnamese (Văn 9) to 14:00-16:00
 *   4 = Create/add afternoon slots for Vietnamese
 */

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Schedule;
use App\Models\Classroom;
use Carbon\Carbon;

echo "\n╔══════════════════════════════════════════════════════════════╗\n";
echo "║         SCHEDULE TIME CORRECTION UTILITY                      ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

// Get option from command line argument
$option = $argv[1] ?? null;

if (!$option) {
    echo "Current Schedule Status:\n";
    echo "─────────────────────────────────────────────────────────────\n\n";
    
    $schedules = Schedule::with('classroom')->get();
    $grouped = [];
    foreach($schedules as $s) {
        $time = "{$s->start_time}-{$s->end_time}";
        if (!isset($grouped[$time])) {
            $grouped[$time] = [];
        }
        $grouped[$time][] = [
            'class' => $s->classroom->name,
            'count' => 1
        ];
    }
    
    foreach($grouped as $time => $items) {
        $classes = array_unique(array_column($items, 'class'));
        $count = count($items);
        echo "[$time] " . implode(', ', $classes) . " - $count sessions\n";
    }
    
    echo "\n\nAvailable Fixes:\n";
    echo "─────────────────────────────────────────────────────────────\n";
    echo "Option 1: Set all Chemistry (Hoá 12-1) → 19:00-21:00\n";
    echo "Option 2: Set all Chemistry (Hoá 12-1) → 19:00-20:30\n";
    echo "Option 3: Set all Vietnamese (Văn 9) → 14:00-16:00 (afternoon)\n";
    echo "Option 4: Create afternoon slot 14:00-16:00 for all classes\n";
    echo "\nUsage: php fix_schedule_times.php [1|2|3|4]\n\n";
    exit(0);
}

if (!in_array($option, ['1', '2', '3', '4'])) {
    echo "Invalid option. Use 1, 2, 3, or 4.\n\n";
    exit(1);
}

echo "Processing option: $option\n\n";

try {
    if ($option == '1') {
        // Option 1: Set Chemistry to 19:00-21:00
        echo "Setting Chemistry (Hoá 12-1) to 19:00-21:00...\n";
        $classroom = Classroom::where('name', 'Hoá 12-1')->first();
        if ($classroom) {
            $updated = Schedule::where('class_id', $classroom->id)
                ->update([
                    'start_time' => '19:00:00',
                    'end_time' => '21:00:00'
                ]);
            echo "✅ Updated $updated Chemistry sessions to 19:00-21:00\n";
        } else {
            echo "❌ Chemistry class not found\n";
        }
    }
    elseif ($option == '2') {
        // Option 2: Set Chemistry to 19:00-20:30
        echo "Setting Chemistry (Hoá 12-1) to 19:00-20:30...\n";
        $classroom = Classroom::where('name', 'Hoá 12-1')->first();
        if ($classroom) {
            $updated = Schedule::where('class_id', $classroom->id)
                ->update([
                    'start_time' => '19:00:00',
                    'end_time' => '20:30:00'
                ]);
            echo "✅ Updated $updated Chemistry sessions to 19:00-20:30\n";
        } else {
            echo "❌ Chemistry class not found\n";
        }
    }
    elseif ($option == '3') {
        // Option 3: Set Vietnamese to 14:00-16:00
        echo "Setting Vietnamese (Văn 9) to 14:00-16:00 (afternoon)...\n";
        $classroom = Classroom::where('name', 'Văn9')->first();
        if ($classroom) {
            $updated = Schedule::where('class_id', $classroom->id)
                ->update([
                    'start_time' => '14:00:00',
                    'end_time' => '16:00:00'
                ]);
            echo "✅ Updated $updated Vietnamese sessions to 14:00-16:00\n";
        } else {
            echo "❌ Vietnamese class not found\n";
        }
    }
    elseif ($option == '4') {
        // Option 4: Create additional afternoon sessions (copy existing evening ones)
        echo "Creating afternoon slots 14:00-16:00 (copying existing schedules)...\n";
        $existingSchedules = Schedule::all();
        $created = 0;
        
        foreach($existingSchedules as $schedule) {
            // Check if afternoon slot already exists for this class and date
            $exists = Schedule::where('class_id', $schedule->class_id)
                ->where('schedule_date', $schedule->schedule_date)
                ->where('start_time', '14:00:00')
                ->exists();
            
            if (!$exists) {
                Schedule::create([
                    'class_id' => $schedule->class_id,
                    'schedule_date' => $schedule->schedule_date,
                    'start_time' => '14:00:00',
                    'end_time' => '16:00:00',
                    'room' => $schedule->room,
                    'notes' => $schedule->notes ? $schedule->notes . ' (Afternoon slot)' : 'Afternoon slot'
                ]);
                $created++;
            }
        }
        echo "✅ Created $created new afternoon sessions at 14:00-16:00\n";
    }
    
    echo "\n✅ Fix completed successfully!\n";
    echo "\nNew Schedule Status:\n";
    echo "─────────────────────────────────────────────────────────────\n";
    
    $schedules = Schedule::with('classroom')->get();
    $grouped = [];
    foreach($schedules as $s) {
        $time = "{$s->start_time}-{$s->end_time}";
        if (!isset($grouped[$time])) {
            $grouped[$time] = [];
        }
        $grouped[$time][] = [
            'class' => $s->classroom->name,
            'count' => 1
        ];
    }
    
    foreach($grouped as $time => $items) {
        $classes = array_unique(array_column($items, 'class'));
        $count = count($items);
        echo "[$time] " . implode(', ', $classes) . " - $count sessions\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n";
