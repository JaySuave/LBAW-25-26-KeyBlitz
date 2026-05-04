<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Key extends Model
{
    use HasFactory;


    protected $table = 'game_item';


    protected $primaryKey = 'id';


    protected $fillable = [
        'owner_id',
        'game_id',
        'region',
        'key_value',
        'price',
    ];


    public $timestamps = true;

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
    public function gameItem()
    {
        return $this->belongsTo(GameItem::class, 'gameitem_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'key_id'); // adjust column if different
    }
}
