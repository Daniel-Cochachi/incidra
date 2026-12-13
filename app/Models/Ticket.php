<?php

namespace App\Models;

use App\Enums\EstadoTicket;
use App\Enums\PrioridadTicket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $table='tickets';

    protected $fillable = [
        'titulo',
        'descripcion',
        'categoria_id'
    ];

    protected function casts(): array
    {
        return [
            'prioridad' => PrioridadTicket::class,
            'estado' => EstadoTicket::class,
            'fecha_resolucion' => 'datetime',
            'fecha_cierre' => 'datetime'
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(
            Categoria::class,
            'categoria_id'
        );
    }

    public function solicitante(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'solicitante_id'
        );
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'tecnico_id'
        );
    }
}
