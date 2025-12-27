<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class MaintenanceRequest extends Model
{
   
    use HasFactory;

    protected $fillable = [
        'property_id', 'user_id', 'problem', 'maintenance_location', 
        'priority', 'status', 'description'
    ];

    
    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function user()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }
}
