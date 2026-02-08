<?php

namespace App\Observers;

use App\Models\Tuition;

class TuitionObserver
{
    /**
     * Handle the Tuition "creating" event.
     */
    public function creating(Tuition $tuition): void
    {
        // Log tuition creation
        \Log::info('Tuition creating', [
            'student_id' => $tuition->student_id,
            'class_id' => $tuition->class_id,
            'amount' => $tuition->amount,
            'status' => $tuition->status
        ]);
    }

    /**
     * Handle the Tuition "created" event.
     */
    public function created(Tuition $tuition): void
    {
        // Log tuition created
        \Log::info('Tuition created successfully', [
            'id' => $tuition->id,
            'student_id' => $tuition->student_id,
            'class_id' => $tuition->class_id,
            'status' => $tuition->status
        ]);
    }

    /**
     * Handle the Tuition "updating" event.
     */
    public function updating(Tuition $tuition): void
    {
        // Log tuition update
        $changes = $tuition->getDirty();
        if (!empty($changes)) {
            \Log::info('Tuition updating', [
                'id' => $tuition->id,
                'changes' => $changes
            ]);
        }
    }

    /**
     * Handle the Tuition "updated" event.
     */
    public function updated(Tuition $tuition): void
    {
        // Log tuition status change for paid
        if ($tuition->wasChanged('status') && $tuition->status === 'paid') {
            \Log::info('Tuition marked as paid', [
                'id' => $tuition->id,
                'student_id' => $tuition->student_id,
                'class_id' => $tuition->class_id,
                'amount' => $tuition->amount,
                'paid_at' => $tuition->paid_at
            ]);
        }
    }

    /**
     * Handle the Tuition "deleting" event.
     */
    public function deleting(Tuition $tuition): void
    {
        //
    }

    /**
     * Handle the Tuition "deleted" event.
     */
    public function deleted(Tuition $tuition): void
    {
        //
    }

    /**
     * Handle the Tuition "restoring" event.
     */
    public function restoring(Tuition $tuition): void
    {
        //
    }

    /**
     * Handle the Tuition "restored" event.
     */
    public function restored(Tuition $tuition): void
    {
        //
    }
}
