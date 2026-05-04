<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    // Definir a primary key
    protected $primaryKey = 'user_id';

    // Gerir os Timestamps
    // Temos 'created_at' mas NÃO 'updated_at' na tabela users.
    // Por isso temos de desligar os timestamps automáticos do Laravel.
    public $timestamps = false;

    // Campos que podem ser preenchidos no registo (Mass Assignment)
    protected $fillable = [
        'username',
        'email',
        'password',
        'is_active',
        'avatar_id',
        
    ];

    // Campos escondidos (não aparecem em JSON)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casts de atributos
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function avatar(): BelongsTo
    {
        return $this->belongsTo(Image::class, 'avatar_id', 'image_id');
    }

    public function getAvatarUrlAttribute(): ?string
    {
        $image = $this->relationLoaded('avatar') ? $this->avatar : $this->avatar()->first();
        if (!$image || empty($image->path)) {
            return null;
        }

        $relative = ltrim((string) $image->path, '/');

        // Search for file directly in public/
        if ($relative !== '' && file_exists(public_path($relative))) {
            return asset($relative);
        }

        return null;
    }

    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class, 'user_id', 'user_id');
    }
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'user_id', 'user_id');
    }

    public function isAdmin(): bool
    {
        if ($this->relationLoaded('admin')) {
            return $this->admin !== null;
        }

        return $this->admin()->exists();
    }
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id', 'user_id');
    }
    public function sellerProfile(): HasOne
    {
        return $this->hasOne(SellerProfile::class, 'user_id', 'user_id');
    }
    public function isSeller(): bool
    {
        // Approved sellers only
        if ($this->relationLoaded('sellerProfile')) {
            return $this->sellerProfile && $this->sellerProfile->status === 'approved';
        }

        return $this->sellerProfile()->where('status', 'approved')->exists();
    }

    public function sellerStatus(): ?string
    {
        if ($this->relationLoaded('sellerProfile')) {
            return $this->sellerProfile?->status;
        }

        return $this->sellerProfile()->value('status');
    }

    public function wishlist()
    {
        return $this->belongsToMany(Game::class, 'wishlist', 'user_id', 'game_id')
            ->withPivot('created_at');
    }

}