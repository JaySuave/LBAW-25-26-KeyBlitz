<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Listing extends Model
{
    protected $table = 'listing';
    protected $primaryKey = 'listing_id';
    public $timestamps = false; 

    protected $fillable = [
        'status',
        'price',
        'discount_percent',
        'created_at',
        'updated_at',
        'game_id',
        'seller_id',
    ];

     protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'price' => 'float',
        'discount_percent' => 'integer',
    ];

    protected $appends = [
        'effective_price',
    ];

    public function getEffectivePriceAttribute(): float
    {
        $price = (float) ($this->price ?? 0);
        $discount = (int) ($this->discount_percent ?? 0);
        $discount = max(0, min(100, $discount));

        return round($price * (1 - $discount / 100), 2);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'game_id', 'game_id');
    }
    public function seller()
    {
        return $this->belongsTo(SellerProfile::class, 'seller_id', 'seller_id');
    }
    public function items()
    {
        return $this->hasMany(GameItem::class, 'listing_id', 'listing_id');

    }
    public function gameItems()
    {
        return $this->hasMany(GameItem::class, 'listing_id', 'listing_id');
    }

    public function orders()
    {
        return $this->belongsToMany(
            Order::class,
            'order_listing',
            'listing_id',
            'order_id'
        )->withPivot('price_at_purchase');
    }
}
