<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Grade extends Model
{
    protected $table = 'grades';

    protected $fillable = [
        'student_id',
        'schedule_id',
        'teacher_id',
        'class_id',
        'score',
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        // Xóa cache khi có grade mới được tạo
        static::created(function ($grade) {
            self::invalidateStudentCache($grade->student_id, $grade->class_id);
        });

        // Xóa cache khi grade được cập nhật
        static::updated(function ($grade) {
            self::invalidateStudentCache($grade->student_id, $grade->class_id);
        });

        // Xóa cache khi grade bị xóa
        static::deleted(function ($grade) {
            self::invalidateStudentCache($grade->student_id, $grade->class_id);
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

    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}

