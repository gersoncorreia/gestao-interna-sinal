<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $fillable = ['company_id', 'name', 'slug', 'segment', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
