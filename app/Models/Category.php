<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'name_en', 'name_ar', 'description_en', 'description_ar', 'icon', 'parent_id', 'is_active'])]
class Category extends Model
{
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }

    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
