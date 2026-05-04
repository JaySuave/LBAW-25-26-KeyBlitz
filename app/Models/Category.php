<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category';
    protected $primaryKey = 'category_id';
    public $timestamps = false;

    protected $fillable = ['name', 'description'];
    public function games()
    {
        return $this->belongsToMany(Game::class, 'game_category', 'category_id', 'game_id');
    }

}