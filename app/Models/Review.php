<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
protected $table = 'review';

    
    protected $primaryKey = 'review_id';
    public $timestamps = false;

    protected $fillable = [
        'game_id',
        'user_id',
        'score',
        'text',
        'date'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function getRatingAttribute()
    {
        return $this->score;
    }

    public function getCommentAttribute()
    {
        return $this->text;
    }

    public function getCreatedAtAttribute()
    {
        return $this->date;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id', 'game_id');
    }
}