<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\Schedule;
use Carbon\Carbon;

class FixStudentConflict extends Command
{
    protected $signature = 'schedule:fix-student-conflict';
    protected $description = 'Fix students who are taking 2 classes at the same time';

    public function handle()
    {
        $this->info('=== SỬA: HỌC SINH HỌC 2 LỚP TRÙNG GIỜ ===');
        $this->newLine();

        $students = Student::with('classrooms')->get();
        $fixedCount = 0;

        foreach ($students as $student) {
            // Count tất cả lớp
            $classCount = 0;
            $classes = [];
            
            if ($student->class_id) {
                $classCount = 1;
                $classes[] = $student->classroom;
            }
            
            if ($student->classrooms) {
                foreach ($student->classrooms as $class) {
                    $classes[] = $class;
                }
            }

            if (count($classes) > 1) {
                $this->line("📚 Xử lý: {$student->full_name} (" . count($classes) . " lớp)");

                // Lấy tất cả schedule
                $allSchedules = [];
                $scheduleToClass = [];
                
                foreach ($classes as $idx => $class) {
                    $schedules = Schedule::where('class_id', $class->id)->get();
                    foreach ($schedules as $schedule) {
                        $key = $schedule->schedule_date->format('Y-m-d') . '|' . $schedule->start_time . '|' . $schedule->end_time;
                        $allSchedules[$key][] = [
                            'schedule' => $schedule,
                            'class' => $class,
                            'index' => $idx
                        ];
                    }
                }

                // Giữ lại lớp đầu tiên, xóa học sinh khỏi lớp khác nếu trùng giờ
                foreach ($allSchedules as $key => $scheduleList) {
                    if (count($scheduleList) > 1) {
                        // Sắp xếp: lớp chính trước
                        usort($scheduleList, function($a, $b) {
                            return $a['index'] - $b['index'];
                        });

                        // Giữ lại lớp đầu tiên
                        $keepClass = $scheduleList[0]['class'];
                        $this->line("   ✅ Giữ lại: {$keepClass->name}");

                        // Xóa khỏi các lớp khác
                        for ($i = 1; $i < count($scheduleList); $i++) {
                            $removeClass = $scheduleList[$i]['class'];
                            
                            // Nếu là lớp chính, xóa class_id
                            if ($student->class_id == $removeClass->id) {
                                $student->update(['class_id' => null]);
                                $this->line("   ❌ Xóa lớp chính: {$removeClass->name}");
                            } else {
                                // Nếu là lớp phụ, xóa khỏi pivot table
                                $student->classrooms()->detach($removeClass->id);
                                $this->line("   ❌ Xóa lớp phụ: {$removeClass->name}");
                            }

                            $fixedCount++;
                        }
                    }
                }

                $this->newLine();
            }
        }

        $this->info('=== KẾT QUẢ ===');
        $this->info("Số lớp đã xóa: {$fixedCount}");
        
        if ($fixedCount === 0) {
            $this->info("✅ Không có học sinh nào bị xung đột");
        } else {
            $this->info("✅ Đã sửa xong!");
        }

        $this->newLine();
        $this->warn('Chú ý: Học sinh bị xóa khỏi lớp nếu trùng giờ với lớp khác.');
    }
}
