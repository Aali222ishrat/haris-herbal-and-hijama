<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [

    'category_id',
    'sub_category_id',
    'name',
    'slug',
    'sku',
    'thumbnail',
    'short_description',
    'description',
    'regular_price',
    'sale_price',

    // 👇 Ye dono add hone chahiye
    'rating',
    'reviews_count',

    'stock',
    'featured',
    'new_arrival',
    'best_seller',
    'trending',
    'status',
    'how_to_use',
    'benefits',
    'brand',
    'weight',
    'made_in',
    'expiry',

];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }
    public function images()
{
    return $this->hasMany(ProductImage::class);
}
public function reviews()
{
    return $this->hasMany(Review::class)
                ->where('approved',1);
}
public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}
public function faqs()
{
    return $this->hasMany(ProductFaq::class)
                ->where('status',1)
                ->orderBy('sort_order');
}
}