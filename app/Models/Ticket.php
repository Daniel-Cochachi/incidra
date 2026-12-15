<?php

namespace App\Models;

use App\Enums\EstadoTicket;
use App\Enums\PrioridadTicket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\RolUsuario;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;


class Ticket extends Model
{
    protected $table = 'tickets';

    protected $fillable = [
        'titulo',
        'descripcion',
        'categoria_id'
    ];

    #[Scope]
    protected function visiblesPara(
        Builder $query,
        Usuario $usuario
    ): void {
        switch ($usuario->rol) {

            case RolUsuario::ADMINISTRADOR:
                break;

            case RolUsuario::TECNICO:

                $query->where(function (Builder $consulta) use ($usuario) {
                    $consulta->where('tecnico_id', $usuario->id)
                        ->orWhere('solicitante_id', $usuario->id);
                });

                break;

            case RolUsuario::EMPLEADO:

                $query->where('solicitante_id', $usuario->id);

                break;

            default:

                $query->whereRaw('1 = 0');

                break;
        }
    }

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
