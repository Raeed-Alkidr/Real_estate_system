<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id', 'user_id', 'amount', 'payment_date', 
        'status', 'due_date', 'invoice_number'
    ];

    public function user()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'invoice_id');
    }

    public function markAsPaid($paymentData)
    {

        $this->update(['status' => 'مدفوعة']);
        
        return $this->payments()->create($paymentData);
    }
}