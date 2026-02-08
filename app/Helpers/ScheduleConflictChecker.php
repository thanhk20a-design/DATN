<?php

namespace App\Helpers;

use App\Models\Schedule;
use App\Models\Student;
use App\Models\Classroom;
use Carbon\Carbon;

/**
 * Kiểm tra xung đột giờ học
 * 
 * Hỗ trợ:
 * 1. Kiểm tra học sinh không học 2 lớp trùng giờ
 * 2. Kiểm tra 2 lớp không cùng phòng, cùng khung giờ
 */
class ScheduleConflictChecker
{
    /**
     * Kiểm tra học sinh có bị xung đột giờ không
     * Trả về mảng các lớp bị xung đột
     * 
     * @param int $studentId ID học sinh
     * @param int $classroomId ID lớp cần kiểm tra
     * @return array Danh sách các xung đột
     */
    public static function checkStudentConflict($studentId, $classroomId)
    {
        $student = Student::find($studentId);
        $classroom = Classroom::find($classroomId);

        if (!$student || !$classroom) {
            return [];
        }

        // Lấy các lớp hiện tại của học sinh
        $currentClasses = $student->classrooms()->where('class_id', '!=', $classroomId)->get();
        if ($student->class_id && $student->class_id != $classroomId) {
            $currentClasses->push($student->classroom);
        }

        $conflicts = [];

        // Lấy lịch của lớp cần đăng ký
        $newClassSchedules = Schedule::where('class_id', $classroomId)->get();

        // Kiểm tra từng lớp hiện tại
        foreach ($currentClasses as $existingClass) {
            $existingSchedules = Schedule::where('class_id', $existingClass->id)->get();

            // Kiểm tra xung đột từng cặp lịch
            foreach ($newClassSchedules as $newSchedule) {
                foreach ($existingSchedules as $existingSchedule) {
                    if (self::schedulesConflict($newSchedule, $existingSchedule)) {
                        $conflicts[] = [
                            'class_id' => $existingClass->id,
                            'class_name' => $existingClass->name,
                            'conflict_date' => $newSchedule->schedule_date->format('d/m/Y'),
                            'conflict_time' => $newSchedule->start_time . ' - ' . $newSchedule->end_time,
                            'existing_time' => $existingSchedule->start_time . ' - ' . $existingSchedule->end_time,
                        ];
                    }
                }
            }
        }

        return $conflicts;
    }

    /**
     * Kiểm tra 2 lớp có bị xung đột giờ + phòng không
     * Trả về true nếu có xung đột
     * 
     * @param int $classroom1Id ID lớp 1
     * @param int $classroom2Id ID lớp 2
     * @return array Danh sách các xung đột
     */
    public static function checkClassroomConflict($classroom1Id, $classroom2Id)
    {
        $class1 = Classroom::find($classroom1Id);
        $class2 = Classroom::find($classroom2Id);

        if (!$class1 || !$class2) {
            return [];
        }

        $conflicts = [];

        // Lấy lịch của cả 2 lớp
        $schedules1 = Schedule::where('class_id', $classroom1Id)->get();
        $schedules2 = Schedule::where('class_id', $classroom2Id)->get();

        // Kiểm tra từng cặp lịch
        foreach ($schedules1 as $schedule1) {
            foreach ($schedules2 as $schedule2) {
                // Kiểm tra cùng ngày, cùng giờ, cùng phòng
                if ($schedule1->schedule_date->isSameDay($schedule2->schedule_date) &&
                    $schedule1->room === $schedule2->room &&
                    self::timesOverlap($schedule1->start_time, $schedule1->end_time, 
                                      $schedule2->start_time, $schedule2->end_time)) {
                    
                    $conflicts[] = [
                        'date' => $schedule1->schedule_date->format('d/m/Y'),
                        'time1' => $schedule1->start_time . ' - ' . $schedule1->end_time,
                        'time2' => $schedule2->start_time . ' - ' . $schedule2->end_time,
                        'room' => $schedule1->room,
                        'class1_name' => $class1->name,
                        'class2_name' => $class2->name,
                    ];
                }
            }
        }

        return $conflicts;
    }

    /**
     * Kiểm tra 2 lịch có xung đột không (cùng ngày + giờ trùng)
     * 
     * @param Schedule $schedule1
     * @param Schedule $schedule2
     * @return bool
     */
    public static function schedulesConflict($schedule1, $schedule2)
    {
        // Kiểm tra cùng ngày
        if (!$schedule1->schedule_date->isSameDay($schedule2->schedule_date)) {
            return false;
        }

        // Kiểm tra giờ trùng
        return self::timesOverlap(
            $schedule1->start_time,
            $schedule1->end_time,
            $schedule2->start_time,
            $schedule2->end_time
        );
    }

    /**
     * Kiểm tra 2 khoảng thời gian có trùng nhau không
     * 
     * @param string $start1 Giờ bắt đầu 1 (H:i:s)
     * @param string $end1 Giờ kết thúc 1 (H:i:s)
     * @param string $start2 Giờ bắt đầu 2 (H:i:s)
     * @param string $end2 Giờ kết thúc 2 (H:i:s)
     * @return bool
     */
    public static function timesOverlap($start1, $end1, $start2, $end2)
    {
        // Parse thành phút để dễ so sánh
        $start1_minutes = self::timeToMinutes($start1);
        $end1_minutes = self::timeToMinutes($end1);
        $start2_minutes = self::timeToMinutes($start2);
        $end2_minutes = self::timeToMinutes($end2);

        // 2 khoảng thời gian không trùng nếu:
        // Khoảng 1 kết thúc trước khoảng 2 bắt đầu
        // Hoặc khoảng 2 kết thúc trước khoảng 1 bắt đầu
        return !($end1_minutes <= $start2_minutes || $end2_minutes <= $start1_minutes);
    }

    /**
     * Chuyển đổi thời gian (H:i:s) thành phút
     * 
     * @param string $time
     * @return int
     */
    public static function timeToMinutes($time)
    {
        $parts = explode(':', $time);
        $hours = (int)$parts[0];
        $minutes = (int)$parts[1];
        return $hours * 60 + $minutes;
    }

    /**
     * Lấy danh sách tất cả xung đột của 1 học sinh
     * 
     * @param int $studentId
     * @return array
     */
    public static function getAllConflicts($studentId)
    {
        $student = Student::find($studentId);
        if (!$student) {
            return [];
        }

        // Lấy tất cả lớp của học sinh
        $classIds = [];
        if ($student->class_id) {
            $classIds[] = $student->class_id;
        }
        $classIds = array_merge($classIds, $student->classrooms()->pluck('class_id')->toArray());
        $classIds = array_unique($classIds);

        $allConflicts = [];

        // Kiểm tra từng cặp lớp
        for ($i = 0; $i < count($classIds); $i++) {
            for ($j = $i + 1; $j < count($classIds); $j++) {
                $conflicts = self::checkStudentConflict($studentId, $classIds[$j]);
                if (!empty($conflicts)) {
                    $allConflicts = array_merge($allConflicts, $conflicts);
                }
            }
        }

        return $allConflicts;
    }
}
