<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchProjectsImage extends Model
{
     protected $fillable = ['research_projects_id', 'image_url'];

     public function researchProject()
    {
        return $this->belongsTo(ResearchProject::class, 'research_projects_id');
    }
}
