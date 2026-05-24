<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'name_en', 'name_ar', 'description_en', 'description_ar', 'category_id', 'is_active'])]
class Product extends Model
{
    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function specs()
    {
        return $this->belongsToMany(Spec::class, 'product_specs')->withPivot('value_en', 'value_ar');
    }

}
