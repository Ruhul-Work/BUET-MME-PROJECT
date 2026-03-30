<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Gallery extends Model
{
    use SoftDeletes;

    protected $table = 'gallery';
    protected $fillable = [
        'id',
        'title',
        'image',
        'video_url',
        'description',
    ];

    public function images()
    {
        return $this->hasMany(GalleryImage::class);
    }
}
