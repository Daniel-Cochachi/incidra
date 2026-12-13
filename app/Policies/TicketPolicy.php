<?php

namespace App\Policies;

use App\Enums\RolUsuario;
use App\Models\Ticket;
use App\Models\Usuario;
use Illuminate\Auth\Access\Response;

class TicketPolicy
{
    public function ver(Usuario $usuario,Ticket $ticket) : bool 
    {
        return match ($usuario->rol){
            RolUsuario::ADMINISTRADOR => true,

            RolUsuario::TECNICO =>
                $ticket->tecnico_id === $usuario->id ||
                $ticket->solicitante_idd === $usuario->id,

            RolUsuario::EMPLEADO =>
                $ticket->solicitante_id === $usuario->id,            
        };
    }

    public function crear(Usuario $usuario) : bool 
    {
        return true;
    }

    public function asignar(Usuario $usuario, Ticket $ticket) : bool 
    {
        return $usuario->rol === RolUsuario::ADMINISTRADOR;    
    }

    public function atender(Usuario $usuario, Ticket $ticket) : bool 
    {
        return $usuario->rol === RolUsuario::TECNICO
            && $ticket->tecnico_id === $usuario->id;    
    }

    public function confirmarSolucion(
        Usuario $usuario,
        Ticket $ticket
    ): bool
    {
        return $ticket->solicitante_id === $usuario->id;
    }
}
