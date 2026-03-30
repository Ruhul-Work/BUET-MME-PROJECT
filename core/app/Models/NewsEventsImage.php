<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsEventsImage extends Model
{
    protected $fillable = ['news_events_id', 'image_url'];

     public function newsEvent()
    {
        return $this->belongsTo(NewsEvents::class, 'news_events_id');
    }
}
