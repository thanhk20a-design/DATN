<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;

class TestScheduleLogic extends Command
{
    protected $signature = 'schedule:test-logic';
    protected $description = 'Test schedule overlap logic';

    public function handle()
    {
        $this->info('=== KIỂM TRA LOGIC TÌM PHÒNG TRỐNG ===');
        $this->newLine();

        // Test function
        $testTimeOverlap = function($start1, $end1, $start2, $end2) {
            $timeToMinutes = function($time) {
                $parts = explode(':', $time);
                return (int)$parts[0] * 60 + (int)$parts[1];
            };
            
            $start1Min = $timeToMinutes($start1);
            $end1Min = $timeToMinutes($end1);
            $start2Min = $timeToMinutes($start2);
            $end2Min = $timeToMinutes($end2);
            
            $overlap = ($start1Min < $end2Min) && ($start2Min < $end1Min);
            
            $this->line("Kiểm tra: [$start1-$end1] vs [$start2-$end2]");
            $this->line("  Phút: [$start1Min-$end1Min] vs [$start2Min-$end2Min]");
            $status = $overlap ? "❌ XUNG ĐỘT" : "✅ KHÔNG XUNG ĐỘT";
            $this->line("  Kết quả: $status");
            $this->newLine();
            
            return $overlap;
        };

        $this->info('TEST LOGIC OVERLAP:');
        $this->newLine();

        $testTimeOverlap('19:00', '20:30', '20:00', '21:00');
        $testTimeOverlap('19:00', '20:30', '20:30', '22:00');
        $testTimeOverlap('19:00', '20:30', '18:00', '19:00');
        $testTimeOverlap('19:00', '20:30', '19:00', '20:30');
        $testTimeOverlap('19:00', '20:30', '19:15', '20:15');

        $this->info('=== KIỂM TRA DATABASE ===');
        $this->newLine();

        $schedules = Schedule::orderBy('schedule_date')
            ->orderBy('start_time')
            ->with('classroom')
            ->get();

        $this->info("Tổng schedule: " . $schedules->count());
        $this->newLine();

        $byRoomDate = [];
        foreach ($schedules as $schedule) {
            $key = $schedule->room . '|' . $schedule->schedule_date->format('Y-m-d');
            if (!isset($byRoomDate[$key])) {
                $byRoomDate[$key] = [];
            }
            $byRoomDate[$key][] = $schedule;
        }

        $conflictCount = 0;
        foreach ($byRoomDate as $key => $roomDateSchedules) {
            if (count($roomDateSchedules) <= 1) continue;
            
            [$room, $date] = explode('|', $key);
            $this->line("🔍 Phòng $room - Ngày $date:");
            
            $hasConflict = false;
            for ($i = 0; $i < count($roomDateSchedules); $i++) {
                for ($j = $i + 1; $j < count($roomDateSchedules); $j++) {
                    $s1 = $roomDateSchedules[$i];
                    $s2 = $roomDateSchedules[$j];
                    
                    $timeToMinutes = function($time) {
                        $parts = explode(':', $time);
                        return (int)$parts[0] * 60 + (int)$parts[1];
                    };
                    
                    $start1Min = $timeToMinutes($s1->start_time);
                    $end1Min = $timeToMinutes($s1->end_time);
                    $start2Min = $timeToMinutes($s2->start_time);
                    $end2Min = $timeToMinutes($s2->end_time);
                    
                    $overlap = ($start1Min < $end2Min) && ($start2Min < $end1Min);
                    
                    if ($overlap) {
                        $this->line("   ❌ XUNG ĐỘT: {$s1->classroom->name} ({$s1->start_time}-{$s1->end_time}) vs {$s2->classroom->name} ({$s2->start_time}-{$s2->end_time})");
                        $hasConflict = true;
                        $conflictCount++;
                    }
                }
            }
            
            if (!$hasConflict) {
                $this->line("   ✅ Không có xung đột");
            }
            $this->newLine();
        }

        $this->info('=== KẾT QUẢ ===');
        $this->info("Tổng số xung đột phòng tìm thấy: $conflictCount");

        if ($conflictCount === 0) {
            $this->info("✓ Database không có xung đột nào!");
        } else {
            $this->warn("⚠️ Phát hiện $conflictCount xung đột");
        }
    }
}
