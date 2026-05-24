<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['product_id', 'spec_id', 'value_en', 'value_ar'])]
class ProductSpec extends Model
{
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function spec()
    {
        return $this->belongsTo(Spec::class);
    }
}
