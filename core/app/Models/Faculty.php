<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faculty extends Model
{
    use SoftDeletes;

    protected $table = 'faculty';
    protected $fillable = [

        'name',
        'email',
        'phone',
        'education',
        'faculty_designation_id',
        'research_interest',
        'image',
        'facebook',
        'linkedin',
        'google_scholar',
        'researchgate',
        'on_leave',
        'sort_order',

    ];

    // pivot relation (many-to-many)
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'faculty_courses', 'faculty_id', 'course_id')->withTimestamps();
    }

    public function designation()
    {
       return $this->belongsTo(FacultyDesignation::class, 'faculty_designation_id');
    }

 
}
