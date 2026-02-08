<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\Schedule;
use App\Helpers\ScheduleConflictChecker;
use Carbon\Carbon;

class TestStudentConflict extends Command
{
    protected $signature = 'schedule:test-student-conflict';
    protected $description = 'Test that a student cannot take 2 classes at the same time';

    public function handle()
    {
        $this->info('=== KIỂM TRA: HỌC SINH KHÔNG THỂ HỌC 2 LỚP CÙNG GIỜ ===');
        $this->newLine();

        // Kiểm tra trong database
        $this->info('1️⃣ KIỂM TRA DỮ LIỆU HIỆN CÓ');
        $this->newLine();

        // Lấy tất cả học sinh
        $students = Student::with('classrooms')->get();

        $this->info("Tổng số học sinh: " . $students->count());
        $this->newLine();

        // Kiểm tra xem học sinh nào học nhiều lớp
        $multiClassStudents = 0;
        $conflictStudents = 0;

        foreach ($students as $student) {
            // Count tất cả lớp (lớp chính + lớp phụ)
            $classCount = 0;
            if ($student->class_id) {
                $classCount = 1;
            }
            if ($student->classrooms) {
                $classCount += $student->classrooms->count();
            }

            if ($classCount > 1) {
                $multiClassStudents++;
                $this->line("📚 {$student->full_name} - Học {$classCount} lớp");

                // Lấy tất cả schedule của học sinh
                $allSchedules = [];
                
                if ($student->class_id) {
                    $mainClassSchedules = Schedule::where('class_id', $student->class_id)->get();
                    $allSchedules = array_merge($allSchedules, $mainClassSchedules->toArray());
                }

                if ($student->classrooms) {
                    foreach ($student->classrooms as $class) {
                        $classSchedules = Schedule::where('class_id', $class->id)->get();
                        $allSchedules = array_merge($allSchedules, $classSchedules->toArray());
                    }
                }

                // Kiểm tra xung đột
                $hasConflict = false;
                for ($i = 0; $i < count($allSchedules); $i++) {
                    for ($j = $i + 1; $j < count($allSchedules); $j++) {
                        $s1 = $allSchedules[$i];
                        $s2 = $allSchedules[$j];

                        // Check nếu cùng ngày
                        $date1 = Carbon::parse($s1['schedule_date'])->format('Y-m-d');
                        $date2 = Carbon::parse($s2['schedule_date'])->format('Y-m-d');

                        if ($date1 === $date2) {
                            // Check nếu giờ overlap
                            $timeToMinutes = function($time) {
                                $parts = explode(':', $time);
                                return (int)$parts[0] * 60 + (int)$parts[1];
                            };

                            $start1 = $timeToMinutes($s1['start_time']);
                            $end1 = $timeToMinutes($s1['end_time']);
                            $start2 = $timeToMinutes($s2['start_time']);
                            $end2 = $timeToMinutes($s2['end_time']);

                            if ($start1 < $end2 && $start2 < $end1) {
                                $this->line("   ❌ XUNG ĐỘT: {$s1['start_time']}-{$s1['end_time']} vs {$s2['start_time']}-{$s2['end_time']} vào ngày {$date1}");
                                $hasConflict = true;
                                $conflictStudents++;
                            }
                        }
                    }
                }

                if (!$hasConflict) {
                    $this->line("   ✅ Không có xung đột");
                }
                
                $this->newLine();
            }
        }

        $this->info("2️⃣ KIỂM TRA LOGIC checkStudentConflict()");
        $this->newLine();

        // Test với các case cụ thể
        if ($students->count() > 0) {
            $testStudent = $students->first();
            
            if ($testStudent->classrooms()->count() > 1) {
                $classes = $testStudent->classrooms;
                if ($classes->count() >= 2) {
                    $class1 = $classes[0];
                    $class2 = $classes[1];

                    $this->line("Test với học sinh: {$testStudent->full_name}");
                    $this->line("- Lớp 1: {$class1->name}");
                    $this->line("- Lớp 2: {$class2->name}");
                    $this->newLine();

                    $conflicts = ScheduleConflictChecker::checkStudentConflict($testStudent->id, $class1->id);
                    
                    if (!empty($conflicts)) {
                        $this->warn("❌ XUNG ĐỘT PHÁT HIỆN:");
                        foreach ($conflicts as $conflict) {
                            $this->line("   - {$conflict['class_name']}: {$conflict['conflict_time']} vào {$conflict['conflict_date']}");
                        }
                    } else {
                        $this->info("✅ Không có xung đột");
                    }
                }
            }
        }

        $this->newLine();
        $this->info('=== KẾT QUẢ ===');
        $this->info("Học sinh học nhiều lớp: {$multiClassStudents}");
        $this->info("Học sinh có xung đột: {$conflictStudents}");

        if ($conflictStudents === 0) {
            $this->info("✅ Hệ thống kiểm soát OK - Không có học sinh nào học 2 lớp trùng giờ");
        } else {
            $this->warn("⚠️  CẢNH BÁO: Có {$conflictStudents} học sinh bị xung đột!");
        }

        $this->newLine();
        $this->info('✓ Kiểm tra xong');
    }
}
