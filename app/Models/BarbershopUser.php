<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarbershopUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'barbershop_id',
        'user_id',
        'role',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function barbershop()
    {
        return $this->belongsTo(Barbershop::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
