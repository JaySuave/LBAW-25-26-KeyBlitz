<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $table = 'image';
    protected $primaryKey = 'image_id';
    public $timestamps = false; 
    protected $fillable = ['path', 'name', 'game_id'];

    // Return a public URL for the stored image file.
    public function getUrlAttribute()
    {
        $raw = (string) ($this->path ?? '');
        $relative = ltrim($raw, '/');
        $filename = basename($relative);

        // Search for files placed under public/ 
        if ($relative !== '') {
            $publicPath = public_path($relative);
            if (file_exists($publicPath)) {
                return asset($relative);
            }
        }

        if ($filename !== '') {
            $legacyPublicPath = public_path('images/game-covers/' . $filename);
            if (file_exists($legacyPublicPath)) {
                return asset('images/game-covers/' . $filename);
            }
        }

        return asset('images/default_cover.png');
    }

    // Relationship to Game
    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id', 'game_id');
    }
}
