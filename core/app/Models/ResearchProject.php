<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResearchProject extends Model
{
    use SoftDeletes;

    protected $table = 'research_projects';
    protected $fillable = [
        'title',
        'slug',
        'current_works',
        'research_group',
        'future_works',
        'specialised_equipment',
        'description',
        'image'
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }
    public function images()
    {
        return $this->hasMany(ResearchProjectsImage::class, 'research_projects_id');
    }
}
