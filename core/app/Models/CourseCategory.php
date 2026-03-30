<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseCategory extends Model
{
    protected $table = 'course_categories';
    protected $fillable =[
        'name'
    ];

    public function course()
    {
        return $this->hasMany(Course::class, 'course_category_id', 'id');
    }
}
