<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndustryService extends Model
{
    protected $table = 'industry_services';
    protected $fillable = [
        'id',
        'title',
        'slug',
        'introduction',
        'consultancy',
        'contact',
        'description'
    ];
}
