<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id', 
        'user_id', 
        'rental_details', 
        'financial_terms', 
        'start_date', 
        'end_date', 
        'status',
        'monthly_rent',
        'security_deposit'
    ];
    
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'monthly_rent' => 'decimal:2',
        'security_deposit' => 'decimal:2',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function user()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'contract_id');
    }

    public function activeInvoices()
    {
        return $this->hasMany(Invoice::class, 'contract_id')->where('status', 'غير_مدفوعة');
    }

    public function generateMonthlyInvoice()
    {
        return $this->invoices()->create([
        'invoice_number' => 'INV-' . now()->format('Ym') . '-' . $this->id,
        'amount' => $this->monthly_rent,
        'due_date' => now()->addMonth(),
        'status' => 'غير_مدفوعة',
        'description' => 'فاتورة إيجار شهر ' . now()->translatedFormat('F Y'),
    ]);
    }
}