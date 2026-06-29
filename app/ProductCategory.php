<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductCategory extends Model
{
	// protected $table='product_categories';
    protected $fillable = ['cat_name','cat_description','status'];

    public function posts(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class,'cat_id','id')->select(['id','cat_id','sub_cat_id','p_name','price','bundle_price','image','status']);
    }

    public static function check_products($value){
        dd($value);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class, 'sub_cat');
    }

}
