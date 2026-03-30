<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResearchPage extends Model
{
   use SoftDeletes;

    protected $table = 'research_pages';
    protected $fillable = [
        'menu_title',
        'page_title',
        'slug',
        'description',
        'status',
    ];
}
