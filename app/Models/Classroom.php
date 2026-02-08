<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $table = 'classes';
    
    protected $fillable = [
        'name',
        'subject_id',
        'teacher_id',
        'max_students',
        'current_students',
        'academic_year',
        'status',
        'tuition_fee',
        'number_of_sessions',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    /**
     * Lấy tất cả học sinh (vừa class_id chính + pivot table)
     */
    public function studentsPivot()
    {
        return $this->belongsToMany(Student::class, 'student_classroom', 'class_id', 'student_id');
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'class_teacher', 'class_id', 'teacher_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }

    public function tuitions()
    {
        return $this->hasMany(Tuition::class, 'class_id');
    }
}
