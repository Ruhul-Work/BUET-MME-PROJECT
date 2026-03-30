<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
      use SoftDeletes;

    protected $table = 'notices';
    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function noticeCategory()
    {
       return $this->belongsTo(NoticeCategory::class);
    }
}
