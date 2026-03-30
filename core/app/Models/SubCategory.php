<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $table = 'academic_subcategories';
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'is_active',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function academics()
    {
        return $this->belongsToMany(Academic::class, 'academic_subcategory', 'sub_category_id', 'academic_id')->withTimestamps();
    }

    public function sub_categories()
    {
        return $this->subCategories();
    }
}
