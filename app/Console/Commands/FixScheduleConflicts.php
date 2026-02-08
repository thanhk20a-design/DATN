<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;

class FixScheduleConflicts extends Command
{
    protected $signature = 'schedule:fix-conflicts';
    protected $description = 'Fix schedule conflicts in database';

    public function handle()
    {
        $this->info('=== SỬA XUNG ĐỘT LỊch HỌC ===');
        $this->newLine();

        $schedules = Schedule::with('classroom')
            ->orderBy('schedule_date')
            ->orderBy('room')
            ->orderBy('start_time')
            ->get();

        // Group theo phòng và ngày
        $byRoomDate = [];
        foreach ($schedules as $schedule) {
            $key = $schedule->room . '|' . $schedule->schedule_date->format('Y-m-d');
            if (!isset($byRoomDate[$key])) {
                $byRoomDate[$key] = [];
            }
            $byRoomDate[$key][] = $schedule;
        }

        $fixedCount = 0;
        $timeToMinutes = function($time) {
            $parts = explode(':', $time);
            return (int)$parts[0] * 60 + (int)$parts[1];
        };

        foreach ($byRoomDate as $key => $roomDateSchedules) {
            if (count($roomDateSchedules) <= 1) continue;
            
            [$room, $date] = explode('|', $key);
            $this->line("🔍 Phòng $room - Ngày $date:");
            
            // Sắp xếp theo start_time
            usort($roomDateSchedules, function($a, $b) {
                return strcmp($a->start_time, $b->start_time);
            });
            
            for ($i = 0; $i < count($roomDateSchedules) - 1; $i++) {
                $current = $roomDateSchedules[$i];
                $next = $roomDateSchedules[$i + 1];
                
                $currentEnd = $timeToMinutes($current->end_time);
                $nextStart = $timeToMinutes($next->start_time);
                
                // Nếu lớp kế tiếp bắt đầu trước lớp hiện tại kết thúc
                if ($nextStart < $currentEnd) {
                    // Dịch lớp kế tiếp
                    $newStartMin = $currentEnd;
                    $newEndMin = $newStartMin + 90; // 1.5 tiếng
                    
                    $newStartHour = intdiv($newStartMin, 60);
                    $newStartMin = $newStartMin % 60;
                    
                    $newEndHour = intdiv($newEndMin, 60);
                    $newEndMin = $newEndMin % 60;
                    
                    $newStartTime = sprintf('%02d:%02d:00', $newStartHour, $newStartMin);
                    $newEndTime = sprintf('%02d:%02d:00', $newEndHour, $newEndMin);
                    
                    $oldTime = $next->start_time . '-' . $next->end_time;
                    $newTime = $newStartTime . '-' . $newEndTime;
                    
                    $next->update([
                        'start_time' => $newStartTime,
                        'end_time' => $newEndTime,
                    ]);
                    
                    $this->line("   ✅ Sửa: {$next->classroom->name}");
                    $this->line("      Từ: $oldTime");
                    $this->line("      Thành: $newTime");
                    
                    $fixedCount++;
                }
            }
            
            $this->newLine();
        }

        $this->info('=== KẾT QUẢ ===');
        $this->info("Số lịch được sửa: $fixedCount");
        
        if ($fixedCount === 0) {
            $this->info("✓ Không tìm thấy xung đột nào!");
        } else {
            $this->info("✓ Đã sửa xong!");
        }
    }
}
