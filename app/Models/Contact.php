<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'user_id', 
        'phone', 
        'whatsapp', 
        'email', 
        'facebook', 
        'instagram', 
        'twitter', 
        'address', 
        'working_hours', 
        'is_public'
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\AppUser');
    }
    
    public function isOwner()
    {
        return optional($this->user)->role === 'owner';
    }
    
    public function isAdmin()
    {
        return optional($this->user)->role === 'admin';
    }
}