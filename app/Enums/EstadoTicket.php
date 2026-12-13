<?php

namespace App\Enums;

enum EstadoTicket: string
{
    case ABIERTO = 'abierto';
    case ASIGNADO = 'asignado';
    case EN_PROGRESO = 'en_progreso';
    case RESUELTO = 'resuelto';
    case CERRADO = 'cerrado';
    case REABIERTO = 'reabierto';
}
