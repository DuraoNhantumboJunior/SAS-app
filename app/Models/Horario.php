<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $fillable = ['disciplina_id', 'sala_id', 'dia_da_semana', 'hora_inicio', 'hora_fim'];

    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class);
    }

    public function sala()
    {
        return $this->belongsTo(Salas::class);
    }
}
