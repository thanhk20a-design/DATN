<?php

namespace App\Observers;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\Tuition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class StudentClassroomObserver
{
    /**
     * When a Model event fires, Laravel calls the observer method
     * This handles both Student updates (class_id) and pivot table changes
     */
    
    /**
     * Khi Student được cập nhật class_id
     */
    public function updated(Student $student): void
    {
        if ($student->wasChanged('class_id')) {
            $oldClassId = $student->getOriginal('class_id');
            $newClassId = $student->class_id;
            
            // If assigned to a new class, create tuition
            if ($newClassId) {
                $this->createTuitionForStudentClass($student->id, $newClassId);
            }
        }
    }
    
    /**
     * Xử lý pivot table changes
     * Called when att() is executed on the relationship
     */
    public function pivotAttached(Student $student, $relationName, $pivotIds): void
    {
        // pivotIds is array of class IDs
        if (is_array($pivotIds)) {
            foreach ($pivotIds as $classId) {
                $this->createTuitionForStudentClass($student->id, $classId);
            }
        } else {
            // Single ID
            $this->createTuitionForStudentClass($student->id, $pivotIds);
        }
    }
    
    /**
     * Tạo tuition cho student + class
     */
    private function createTuitionForStudentClass($studentId, $classId): void
    {
        $student = Student::find($studentId);
        $classroom = Classroom::find($classId);
        
        if (!$student || !$classroom) {
            return;
        }
        
        // Kiểm tra tuition đã tồn tại
        $existing = Tuition::where('student_id', $student->id)
            ->where('class_id', $classroom->id)
            ->exists();
        
        if (!$existing) {
            // Tạo tuition
            $tuitionAmount = ($classroom->tuition_fee ?? 0) * ($classroom->number_of_sessions ?? 0);
            
            Tuition::create([
                'student_id' => $student->id,
                'class_id' => $classroom->id,
                'amount' => $tuitionAmount,
                'status' => 'unpaid',
             ]);
            
            \Log::info('Tuition created automatically for enrollment', [
                'student_id' => $student->id,
                'class_id' => $classroom->id,
                'amount' => $tuitionAmount,
            ]);
        }
    }
}
