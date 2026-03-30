<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DownloadCategory extends Model
{
    protected $table = 'download_categories';
    protected $fillable = ['name'];

    public function downloads()
    {
        return $this->hasMany(Download::class, 'download_category_id');
    }
}
