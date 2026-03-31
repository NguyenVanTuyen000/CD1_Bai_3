<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    protected $fillable = ['name', 'email'];
    protected $table = 'students';

    /**
     * Get all enrollments for the student
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    /**
     * Get all courses the student is enrolled in
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments', 'student_id', 'course_id')
                    ->withTimestamps();
    }

    /**
     * Get total credits for the student
     */
    public function getTotalCredits(): int
    {
        return (int) $this->courses()->sum('credits');
    }

    /**
     * Check if student can enroll in a course
     */
    public function canEnroll(Course $course): bool
    {
        $currentCredits = $this->getTotalCredits();
        return ($currentCredits + $course->credits) <= 18;
    }

    /**
     * Check if student is already enrolled in a course
     */
    public function isEnrolled(Course $course): bool
    {
        return $this->enrollments()
                    ->where('course_id', $course->id)
                    ->exists();
    }
}

