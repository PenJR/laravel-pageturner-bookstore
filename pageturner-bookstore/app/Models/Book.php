<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Book extends Model
{
use HasFactory;
protected $fillable = [
'category_id',
'title',
'author',
'isbn',
'price',
'stock_quantity',
'description',
'cover_image',
];
public function category()
{
return $this->belongsTo(Category::class);
}
public function reviews()
{
return $this->hasMany(Review::class);
}
public function orderItems()
{
return $this->hasMany(OrderItem::class);
}
// Accessor for average rating
public function getAverageRatingAttribute()
{
return $this->reviews()->avg('rating') ?? 0;


}
public function cartItems()
{
    return $this->hasMany(CartItem::class);
}

public function getCoverImageAttribute($value)
{
    return $value ?? 'books/default-book.jpg';
}

public function orders()
{
    return $this->belongsToMany(Order::class, 'order_items')
        ->withPivot('quantity', 'price')
        ->withTimestamps();
}
}