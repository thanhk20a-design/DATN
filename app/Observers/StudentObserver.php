<?php

namespace App\Observers;

use App\Models\Student;

class StudentObserver
{
    /**
     * Handle the Student "updating" event.
     * This tracks when a student is updated or assigned to a classroom
     */
    public function updating(Student $student): void
    {
        $changes = $student->getDirty();
        if (isset($changes['class_id'])) {
            \Log::info('Student classroom assignment updating', [
                'id' => $student->id,
                'old_class_id' => $student->getOriginal('class_id'),
                'new_class_id' => $changes['class_id']
            ]);
        }
    }

    /**
     * Handle the Student "updated" event.
     */
    public function updated(Student $student): void
    {
        if ($student->wasChanged('class_id')) {
            \Log::info('Student classroom assignment updated', [
                'id' => $student->id,
                'class_id' => $student->class_id
            ]);
        }
    }

    /**
     * Handle the Student "created" event.
     */
    public function created(Student $student): void
    {
        \Log::info('Student created', [
            'id' => $student->id,
            'user_id' => $student->user_id,
            'class_id' => $student->class_id
        ]);
    }
}
