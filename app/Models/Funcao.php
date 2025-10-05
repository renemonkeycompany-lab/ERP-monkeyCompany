<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Funcao extends Model
{
    use HasFactory;

    protected $table = 'funcoes';

    protected $fillable = [
        'nome',
        'status',
        'descricao'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    /**
     * Relacionamento com usuários
     */
    public function usuarios()
    {
        return $this->hasMany(User::class);
    }
}
