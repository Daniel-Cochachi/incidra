<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\RolUsuario;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'email', 'password', 'departamento_id'])]
#[Hidden(['password', 'remember_token'])]
class Usuario extends Authenticatable
{

    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'rol' => RolUsuario::class,
        ];
    }

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(
            Departamento::class,
            'departamento_id'
        );
    }

    public function ticketsSolicitados(): HasMany
    {
        return $this->hasMany(
            Ticket::class,
            'solicitante_id'
        );
    }

    public function ticketsAsignados(): HasMany
    {
        return $this->hasMany(
            Ticket::class,
            'tecnico_id'
        );
    }
}
