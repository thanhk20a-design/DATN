<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\Grade;
use Carbon\Carbon;

class VerifyScheduleRecords extends Command
{
    protected $signature = 'schedule:verify-records {--schedule-id= : Specific schedule ID to verify}';
    protected $description = 'Verify that all records for schedules are properly saved in database';

    public function handle()
    {
        $this->info('🔍 Verifying Schedule Records Integrity...\n');

        $query = Schedule::with(['classroom.students']);
        
        if ($scheduleId = $this->option('schedule-id')) {
            $query->where('id', $scheduleId);
            $this->info("Checking schedule ID: {$scheduleId}\n");
        }

        $schedules = $query->get();

        if ($schedules->isEmpty()) {
            $this->error('No schedules found.');
            return;
        }

        $totalSchedules = $schedules->count();
        $this->info("Total schedules to check: {$totalSchedules}\n");

        foreach ($schedules as $schedule) {
            $this->line("─────────────────────────────────────────────────");
            $this->info("📅 Schedule ID: {$schedule->id}");
            $this->line("   Class: {$schedule->classroom->name}");
            $this->line("   Date: {$schedule->schedule_date->format('d/m/Y')}");
            $this->line("   Time: " . substr($schedule->start_time, 0, 5) . " - " . substr($schedule->end_time, 0, 5));

            $primaryStudents = $schedule->classroom->students;
            $pivotStudents = $schedule->classroom->studentsPivot()->get();
            $allStudents = $primaryStudents->merge($pivotStudents)->unique('id');
            $studentCount = $allStudents->count();
            $this->line("   Total Students: {$studentCount}");

            // Check attendance records
            $attendanceRecords = Attendance::where('schedule_id', $schedule->id)->count();
            $gradeRecords = Grade::where('schedule_id', $schedule->id)->count();

            $this->line("   Attendance Records: {$attendanceRecords}");
            $this->line("   Grade Records: {$gradeRecords}");

            if ($attendanceRecords > 0) {
                $this->line("   ✅ Attendance data exists");
                $attendances = Attendance::where('schedule_id', $schedule->id)->get();
                foreach ($attendances as $att) {
                    $student = $att->student;
                    $this->line("      • {$student->full_name}: {$att->status}" . ($att->notes ? " ({$att->notes})" : ""));
                }
            } else {
                $this->line("   ⚠️  No attendance data");
            }

            if ($gradeRecords > 0) {
                $this->line("   ✅ Grade data exists");
                $grades = Grade::where('schedule_id', $schedule->id)->get();
                foreach ($grades as $grade) {
                    $student = $grade->student;
                    $this->line("      • {$student->full_name}: {$grade->score}/10" . ($grade->notes ? " ({$grade->notes})" : ""));
                }
            } else {
                $this->line("   ⚠️  No grade data");
            }

            // Check consistency
            if ($attendanceRecords > $studentCount) {
                $this->warn("   ⚠️  WARNING: Attendance records ({$attendanceRecords}) > Students ({$studentCount})");
            }
            
            if ($gradeRecords > $studentCount) {
                $this->warn("   ⚠️  WARNING: Grade records ({$gradeRecords}) > Students ({$studentCount})");
            }
        }

        $this->line("─────────────────────────────────────────────────");
        $this->info('\n✅ Verification Complete!');

        // Summary
        $totalAttendance = Attendance::count();
        $totalGrades = Grade::count();
        
        $this->newLine();
        $this->info("📊 Database Summary:");
        $this->line("   Total Attendance Records: {$totalAttendance}");
        $this->line("   Total Grade Records: {$totalGrades}");
    }
}
