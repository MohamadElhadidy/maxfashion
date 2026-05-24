<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;


#[Fillable(['name_en', 'name_ar', 'unit'])]
class Spec extends Model
{
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_specs')->withPivot('value_en', 'value_ar');
    }
}
