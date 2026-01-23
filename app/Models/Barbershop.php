<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barbershop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'document',
        'email',
        'phone',
        'city',
        'state',
        'timezone',
        'is_active',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'barbershop_users')
            ->withPivot(['role', 'is_active'])
            ->withTimestamps();
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function professionals()
    {
        return $this->hasMany(Professional::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function financialEntries()
    {
        return $this->hasMany(FinancialEntry::class);
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }
}
