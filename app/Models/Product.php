<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'price_promo', 'image', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function labels()
    {
        return $this->belongsToMany(Label::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Prix effectif (promo ou normal)
    public function getEffectivePriceAttribute(): float
    {
        $hasPromo = $this->labels->contains(fn($l) => strtolower($l->name) === 'promo');
        return ($hasPromo && $this->price_promo) ? $this->price_promo : $this->price;
    }
}