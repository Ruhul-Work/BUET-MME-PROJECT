<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabImage extends Model
{
    protected $table = 'lab_images';
    protected $fillable = [
        'lab_id',
        'image'
    ];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }
}
