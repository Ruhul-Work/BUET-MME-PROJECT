<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoticeCategory extends Model
{
    protected $table = 'notice_categories';
    protected $fillable = [
        'name',
        'description',
    ];

    public function notice()
    {
      return $this->hasMany(Notice::class);
    }
}
