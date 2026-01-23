<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'barbershop_id',
        'customer_id',
        'professional_id',
        'service_id',
        'scheduled_at',
        'duration_minutes',
        'status',
        'price',
        'payment_status',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'duration_minutes' => 'integer',
        'price' => 'decimal:2',
    ];

    public function barbershop()
    {
        return $this->belongsTo(Barbershop::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function commission()
    {
        return $this->hasOne(Commission::class);
    }

    public function financialEntries()
    {
        return $this->hasMany(FinancialEntry::class);
    }
}
