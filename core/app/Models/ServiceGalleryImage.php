<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceGalleryImage extends Model
{
    protected $table = 'service_gallery_images';
    protected $fillable = [
        'service_gallery_id',
        'image_url'
    ];

    public function servicegallery()
    {
        return $this->belongsTo(ServiceGallery::class, 'service_gallery_id');
    }
}
