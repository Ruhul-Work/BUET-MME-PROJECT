<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Academic extends Model
{
    // use SoftDeletes;

    protected $table = 'academics';

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        // 'courses',
        'image',
        'syllabus',
        'credits',
        'pre_requisites',
    ];

    public function category()
    {
        return $this->belongsTo(AcademicCategory::class, 'category_id');
    }

    // public function course()
    // {
    //     return $this->belongsTo(Course::class, 'courses');
    // }

      public function courses()
    {
        return $this->belongsToMany(Course::class, 'academic_courses', 'academic_id', 'course_id')->withTimestamps();
    }
}
