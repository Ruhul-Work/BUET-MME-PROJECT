<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicCategory extends Model
{
    protected $table = 'academic_category';

    protected $fillable = [
        'title',
        'slug',
        'image',
        'description',
        'status',
    ];

    public function academics()
    {
        return $this->hasMany(Academic::class, 'category_id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}

