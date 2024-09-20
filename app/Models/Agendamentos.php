<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agendamentos extends Model
{
    use HasFactory;
    protected $fillable = [
        'sala_id', 
        'usuario_id', 
        'tipo_evento', 
        'data', 
        'horario_inicio', 
        'horario_termino', 
        'recorrente', 
        'status'
    ];

    public function sala()
    {
        return $this->belongsTo(Salas::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}
