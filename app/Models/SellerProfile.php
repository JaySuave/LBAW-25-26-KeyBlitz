<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class SellerProfile extends Model
{
    protected $table = 'seller_profile'; 
    protected $primaryKey = 'seller_id'; 

    protected $fillable=[
        'user_id',
        'status',
        'rep_badge',
        'no_sales'
    ];
    public $timestamps = false;


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }


    public function listings()
    {
        return $this->hasMany(Listing::class, 'seller_id', 'seller_id');
    }
    
    
}
