<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Property extends Model
{
   use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'type', 'price', 'location', 'status', 'description'
    ];

    
    public function user()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class, 'property_id');
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'property_id');
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class, 'property_id');
    }

    public function activeContract()
    {
        return $this->hasOne(Contract::class, 'property_id')->where('status', 'نشط');
    }
}
