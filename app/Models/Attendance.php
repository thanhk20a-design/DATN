<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Attendance extends Model
{
    use SoftDeletes;

    protected $table = 'attendances';

    protected $fillable = [
        'student_id',
        'class_id',
        'session_id',
        'schedule_id',
        'user_id',
        'status',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        // Xóa cache khi có attendance mới được tạo
        static::created(function ($attendance) {
            self::invalidateStudentCache($attendance->student_id, $attendance->class_id);
        });

        // Xóa cache khi attendance được cập nhật
        static::updated(function ($attendance) {
            self::invalidateStudentCache($attendance->student_id, $attendance->class_id);
        });

        // Xóa cache khi attendance bị xóa
        static::deleted(function ($attendance) {
            self::invalidateStudentCache($attendance->student_id, $attendance->class_id);
        });
    }

    /**
     * Xóa cache báo cáo của học viên
     */
    private static function invalidateStudentCache($studentId, $classId)
    {
        $student = Student::find($studentId);
        if ($student) {
            // Xóa cache cho lớp cụ thể
            if ($classId) {
                $cacheKey = "student_report_{$studentId}_{$classId}_" . date('Y-m-d');
                Cache::forget($cacheKey);
            }
            
            // Xóa cache cho tất cả lớp
            $cacheKeyAll = "student_report_{$studentId}_all_" . date('Y-m-d');
            Cache::forget($cacheKeyAll);
            
            // Xóa cache dựa trên lớp hiện tại của học viên
            if ($student->class_id) {
                $cacheKeyStudent = "student_report_{$studentId}_{$student->class_id}_" . date('Y-m-d');
                Cache::forget($cacheKeyStudent);
            }
        }
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function session()
    {
        return $this->belongsTo(ClassSession::class, 'session_id');
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

