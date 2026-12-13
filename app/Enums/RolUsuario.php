<?php


namespace App\Enums;

enum RolUsuario: string
{
    case ADMINISTRADOR = 'administrador';
    case TECNICO = 'tecnico';
    case EMPLEADO = 'empleado';
}
