<?php

namespace App\Http\Controllers;

use App\Enums\EstadoTicket;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Builder;

class PanelController extends Controller
{
    public function index(Request $request): View
    {

        /** @var Usuario $usuario */
        $usuario = $request->user();

        /** @var Builder<Ticket> $consulta */
        $consulta = Ticket::query()->visiblesPara($usuario);

        $estadisticas = [
            'total' => (clone $consulta)->count(),

            'abiertos' => (clone $consulta)
                ->where('estado', EstadoTicket::ABIERTO->value)
                ->count(),

            'en_progreso' => (clone $consulta)
                ->where('estado', EstadoTicket::EN_PROGRESO->value)
                ->count(),

            'resueltos' => (clone $consulta)
                ->where('estado', EstadoTicket::RESUELTO->value)
                ->count(),
        ];

        $ticketsRecientes = (clone $consulta)
            ->with(['categoria', 'solicitante', 'tecnico'])
            ->latest()
            ->limit(5)
            ->get();

        return view('panel.index', compact(
            'estadisticas',
            'ticketsRecientes'
        ));
    }
}
