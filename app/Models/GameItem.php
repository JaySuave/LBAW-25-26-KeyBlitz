<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameItem extends Model
{
    protected $table = 'game_item';
    protected $primaryKey = 'gameitem_id';
    public $timestamps = false;

    protected $fillable = [
        'key_value',
        'region',
        'game_id',
        'listing_id',
        'owner_id',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'game_id', 'game_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id', 'user_id');
    }
     public function listing()
    {
        return $this->belongsTo(Listing::class, 'listing_id', 'listing_id');
    }
    public function keys()
    {
        return $this->hasMany(Key::class, 'gameitem_id'); 
    }
}
