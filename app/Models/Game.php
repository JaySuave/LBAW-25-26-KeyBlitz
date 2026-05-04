<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Game extends Model
{
    // Define a tabela e chave primária conforme o schema.sql
    protected $table = 'game';
    protected $primaryKey = 'game_id';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'platform', // Coluna ENUM na tabela game
        'description',
        'release_date',
        'rating'
    ];

    // Relação com Categorias
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'game_category', 'game_id', 'category_id');
    }


    //review relation
    public function reviews()
    {
        return $this->hasMany(Review::class, 'game_id', 'game_id');
    }

    // --- FILTROS (US02) ---

    // 1. Pesquisa por Título (Coluna 'title')
    public function scopeSearch($query, $term)
    {
        if (!$term) {
            return $query;
        }

        $term = trim($term);

        if (mb_strlen($term) < 3) {
            return $query->where('title', 'ilike', '%' . $term . '%');
        }

        $tokens = array_filter(
            preg_split('/\s+/', $term),
            fn($token) => mb_strlen($token) >= 3
        );

        if (empty($tokens)) {
            return $query->where('title', 'ilike', '%' . $term . '%');
        }

        $tsQuery = collect($tokens)
            ->map(function ($token) {
                $sanitized = preg_replace("/[^\pL\pN]/u", '', $token);
                return $sanitized ? $sanitized . ':*' : null;
            })
            ->filter()
            ->implode(' & ');

        if (empty($tsQuery)) {
            return $query->where('title', 'ilike', '%' . $term . '%');
        }

        // Build a weighted tsvector: title (A), description (B), categories (C)
        $categorySubquery = "(select string_agg(\"category\".name, ' ') from \"category\" join \"game_category\" gc on gc.category_id = \"category\".category_id where gc.game_id = \"game\".game_id)";

        $tsVectorExpr = "setweight(to_tsvector('english', coalesce(\"game\".title, '')), 'A') || " .
                        "setweight(to_tsvector('english', coalesce(\"game\".description, '')), 'B') || " .
                        "setweight(to_tsvector('english', coalesce($categorySubquery, '')), 'C')";

        return $query->whereRaw(
            "($tsVectorExpr) @@ to_tsquery('english', ?)",
            [$tsQuery]
        );
    }

    // 2. Filtro por Categoria
    public function scopeFilterByCategory($query, $categoryId)
    {
        if ($categoryId) {
            return $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('category.category_id', $categoryId);
            });
        }
        return $query;
    }

    // 3. Filtro por Plataforma (Coluna 'platform' na tabela game)
    public function scopeFilterByPlatform($query, $platform)
    {
        if ($platform) {
            return $query->where('platform', $platform);
        }
        return $query;
    }

    // Users who added this game to their wishlist
    public function wishers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlist', 'game_id', 'user_id')
            ->withPivot('created_at');
    }

    //relationship with image
    public function image()
    {
        return $this->hasOne(Image::class, 'game_id', 'game_id');

    }

    public function listings()
    {
        return $this->hasMany(Listing::class, 'game_id', 'game_id');
    }
    protected $appends = ['rating'];

    public function getRatingAttribute()
    {
        return $this->reviews_avg_score ?? 0;
    }



}