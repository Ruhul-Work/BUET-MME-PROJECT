<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicSubCategory extends Model
{
    protected $table = 'academic_subcategory';
    protected $fillable = [
        'academic_subcategory',
        'academic_id',
        'sub_category_id',
        
    ];
}
