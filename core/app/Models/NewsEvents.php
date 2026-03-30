<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class NewsEvents extends Model
{
    use SoftDeletes;

    protected $table = 'news_events';
    protected $fillable = [

        'event_type',
        'title',
        'location',
       'start_date',
        'end_date',
        'start_time',
        'end_time',
        'description',
        'image',
    ];

    public function images()
    {
        return $this->hasMany(NewsEventsImage::class);
    }
}
