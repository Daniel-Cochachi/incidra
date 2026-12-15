@extends('layouts.panel')

@section('titulo', 'Panel general | Incidra')

@section('titulo-pagina', 'Inicio')

@section('contenido-panel')

    <section class="pagina-cabecera">

        <span class="pagina-etiqueta">
            RESUMEN GENERAL
        </span>

        <h1 class="pagina-titulo">
            Panel de incidencias
        </h1>

        <p class="pagina-descripcion">
            Bienvenido, {{ auth()->user()->nombre }}.
            Supervisa tu actividad de soporte
        </p>

    </section>

    <section class="estadisticas-grid">

        <x-tarjeta-estadistica titulo="Total de tickets" :valor="$estadisticas['total']" icono="ticket" variante="primaria" />

        <x-tarjeta-estadistica titulo="Tickets abiertos" :valor="$estadisticas['abiertos']" icono="inbox" variante="azul" />

        <x-tarjeta-estadistica titulo="En progreso" :valor="$estadisticas['en_progreso']" icono="clock" variante="naranja" />

        <x-tarjeta-estadistica titulo="Resueltos" :valor="$estadisticas['resueltos']" icono="circle-check" variante="verde" />

    </section>
    <section class="tarjeta">

        <div class="tarjeta-cabecera">

            <h2 class="tarjeta-titulo">
                Incidencias recientes
            </h2>

            <p class="tarjeta-descripcion">
                Últimas solicitudes de soporte registradas.
            </p>

        </div>

        @if ($ticketsRecientes->isEmpty())

            <div class="estado-vacio">

                <div class="estado-vacio-icono">
                    <i data-lucide="inbox"></i>
                </div>

                <h3 class="estado-vacio-titulo">
                    Todavía no hay incidencias
                </h3>

                <p class="estado-vacio-descripcion">
                    Las solicitudes de soporte aparecerán
                    aquí cuando se registren nuevos tickets.
                </p>

            </div>
        @else
            <div class="tabla-contenedor">

                <table class="tabla">

                    <thead>
                        <tr>
                            <th scope="col">Código</th>
                            <th scope="col">Incidencia</th>
                            <th scope="col">Solicitante</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Fecha</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($ticketsRecientes as $ticket)
                            <tr>

                                <td class="tabla-codigo">
                                    {{ $ticket->codigo }}
                                </td>

                                <td>
                                    <p class="tabla-texto">
                                        {{ $ticket->titulo }}
                                    </p>

                                    <span class="tabla-secundario">
                                        {{ $ticket->categoria->nombre }}
                                    </span>
                                </td>

                                <td>
                                    {{ $ticket->solicitante->nombre }}
                                </td>

                                <td>
                                    <x-estado-ticket :estado="$ticket->estado" />
                                </td>

                                <td class="tabla-fecha">
                                    {{ $ticket->created_at->format('d/m/Y') }}
                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </section>

@endsection
