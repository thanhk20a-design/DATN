<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Schedule extends Model
{
    protected $table = 'schedules';

    protected $fillable = [
        'class_id',
        'schedule_date',
        'start_time',
        'end_time',
        'room',
        'notes',
        'tuition_fee',
        'num_sessions',
    ];

    protected $casts = [
        'schedule_date' => 'date',
        'start_time' => 'string',  // Đảm bảo return string, không cố format
        'end_time' => 'string',     // Đảm bảo return string, không cố format
    ];

    /**
     * Get start time - đảm bảo format H:i:s từ database
     * ⚠️ REMOVED accessor vì nó gây lỗi khi format lại
     * Database trả về H:i:s format, không cần format lại
     */
    // public function getStartTimeAttribute($value)
    // {
    //     if ($value instanceof Carbon) {
    //         return $value->format('H:i:s');
    //     }
    //     return $value;
    // }

    /**
     * Get end time - đảm bảo format H:i:s từ database
     * ⚠️ REMOVED accessor vì nó gây lỗi khi format lại
     */
    // public function getEndTimeAttribute($value)
    // {
    //     if ($value instanceof Carbon) {
    //         return $value->format('H:i:s');
    //     }
    //     return $value;
    // }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function teacher()
    {
        return $this->hasOneThrough(Teacher::class, Classroom::class, 'id', 'id', 'class_id', 'teacher_id');
    }
}
