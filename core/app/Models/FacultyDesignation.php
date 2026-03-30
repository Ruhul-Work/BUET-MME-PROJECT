<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacultyDesignation extends Model
{
   protected $table = 'faculty_designations';
    protected $fillable = [
        'designation_name',
    ];



    public function faculties()
    {
        return $this->hasMany(Faculty::class, 'faculty_designation_id');
    }
}
