<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'date_of_birth',
        'gender',
        'address',
        'parent_phone',
        'parent_name',
        'status',
        'role',
        'class_id',
        'user_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * These attributes will be included in JSON responses
     */
    protected $appends = ['name', 'email'];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    /**
     * Quan hệ nhiều-nhiều với Classroom
     * Học viên có thể thuộc nhiều lớp
     */
    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'student_classroom', 'student_id', 'class_id');
    }

    /**
     * Quan hệ với User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Quan hệ với Tuition (học phí)
     */
    public function tuitions()
    {
        return $this->hasMany(Tuition::class);
    }

    /**
     * Provide a "class" attribute so views using $student->class still work.
     */
    public function getClassAttribute()
    {
        return $this->classroom;
    }

    /**
     * Get the student's name from User relationship or use full_name
     */
    public function getNameAttribute()
    {
        if ($this->user && $this->user->name) {
            return $this->user->name;
        }
        return $this->full_name;
    }

    /**
     * Get the student's email from User relationship
     */
    public function getEmailAttribute()
    {
        if ($this->user && $this->user->email) {
            return $this->user->email;
        }
        return null;
    }
}
