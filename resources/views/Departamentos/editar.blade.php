@extends('layouts.panel')

@section('titulo', 'Editar departamento | Incidra')

@section('titulo-pagina', 'Editar departamento')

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
            Editar departamento
        </h1>

        <p class="pagina-descripcion">
            Actualiza la información del departamento.
        </p>

    </section>

    <section class="tarjeta tarjeta-formulario">

        <div class="tarjeta-cabecera">

            <h2 class="tarjeta-titulo">
                Información del departamento
            </h2>

            <p class="tarjeta-descripcion">
                Modifica los datos de {{ $departamento->nombre }}.
            </p>

        </div>

        <form
            action="{{ route('departamentos.update', $departamento) }}"
            method="POST"
            class="formulario-modulo">

            @csrf
            @method('PUT')

            @include('departamentos.formulario')

            <div class="formulario-acciones">

                <a href="{{ route('departamentos.index') }}"
                    class="boton boton-secundario">

                    Cancelar

                </a>

                <button type="submit"
                    class="boton boton-primario">

                    Guardar cambios

                </button>

            </div>

        </form>

    </section>

@endsection