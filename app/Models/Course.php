<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    protected $fillable = ['name', 'credits', 'description'];
    protected $table = 'courses';

    /**
     * Get all enrollments for the course
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'course_id');
    }

    /**
     * Get all students enrolled in the course
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'enrollments', 'course_id', 'student_id')
                    ->withTimestamps();
    }

    /**
     * Get the number of students enrolled
     */
    public function getEnrolledCount(): int
    {
        return $this->enrollments()->count();
    }
}

