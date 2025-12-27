<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Profile extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id', 'date_of_birth', 'avatar', 'city', 'neighborhood', 'street'
    ];

    
    public function user()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }
}
