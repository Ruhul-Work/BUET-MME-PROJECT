<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ServiceGallery extends Model
{
    use SoftDeletes;

    protected $table = 'service_gallery';
    protected $fillable = [
        'id',
        'title',
        'image',
        'description',
    ];

    public function images()
    {
        return $this->hasMany(ServiceGalleryImage::class);
    }
}
