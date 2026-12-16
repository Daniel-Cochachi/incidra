@extends('layouts.app')

@section('contenido')
    <div class="estructura-panel">

        @include('parciales.sidebar')

        <div class="area-principal">

            @include('parciales.encabezado')

            <main class="contenido-panel">

                @if (session('exito'))
                    <x-alerta tipo="exito" :mensaje="session('exito')" />
                @endif

                @yield('contenido-panel')

            </main>

        </div>

    </div>
@endsection
