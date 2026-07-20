<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchPage extends Model
{

    protected $table    = 'research_pages';
    protected $fillable = [
        'menu_title',
        'page_title',
        'slug',
        'description',
        'status',
    ];
}
