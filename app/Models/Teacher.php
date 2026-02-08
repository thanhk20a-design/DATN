<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Teacher extends Model
{
    protected $table = 'teachers';

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'date_of_birth',
        'gender',
        'address',
        'qualification',
        'experience',
        'status',
        'user_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Quan hệ many-to-many với Subject
     */
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'subject_teacher');
    }

    /**
     * Quan hệ với User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Quan hệ many-to-many với Classroom
     */
    public function classes()
    {
        return $this->belongsToMany(Classroom::class, 'class_teacher', 'teacher_id', 'class_id');
    }
}
