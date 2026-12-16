@extends('layouts.panel')

@section('titulo', 'Nuevo departamento | Incidra')

@section('titulo-pagina', 'Nuevo departamento')

@section('contenido-panel')

    <section class="pagina-cabecera">

        <a href="{{ route('departamentos.index') }}"
            class="enlace-volver">

            ← Volver a departamentos

        </a>

        <span class="pagina-etiqueta">
            ADMINISTRACIÓN
        </span>

        <h1 class="pagina-titulo">
            Nuevo departamento
        </h1>

        <p class="pagina-descripcion">
            Registra una nueva área de trabajo
        </p>

    </section>

    <section class="tarjeta tarjeta-formulario">

        <div class="tarjeta-cabecera">

            <h2 class="tarjeta-titulo">
                Información del departamento
            </h2>

            <p class="tarjeta-descripcion">
                Completa los datos generales
            </p>

        </div>

        <form
            action="{{ route('departamentos.store') }}"
            method="POST"
            class="formulario-modulo">

            @csrf

            @include('departamentos.formulario')

            <p class="formulario-ayuda">
                El departamento se registrará como activo
            </p>

            <div class="formulario-acciones">

                <a href="{{ route('departamentos.index') }}"
                    class="boton boton-secundario">

                    Cancelar

                </a>

                <button type="submit"
                    class="boton boton-primario">

                    Guardar departamento

                </button>

            </div>

        </form>

    </section>

@endsection