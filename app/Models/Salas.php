<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salas extends Model
{
    use HasFactory;
    protected $fillable = [
        'nome',
        'tipo', 
        'capacidade', 
        'registado_por'
    ];
    public function agendamentos()
    {
        return $this->hasMany(Agendamentos::class);
    }

    public function chefe()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
