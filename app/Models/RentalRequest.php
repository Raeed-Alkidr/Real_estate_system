<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalRequest extends Model
{
    protected $fillable = [
        'property_id',
        'tenant_id', 
        'message',
        'status', 
        'admin_id', 
        'approved_at'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(AppUser::class, 'tenant_id');
    }

    public function admin()
    {
        return $this->belongsTo(AppUser::class, 'admin_id');
    }
}