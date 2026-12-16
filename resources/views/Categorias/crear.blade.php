@extends('layouts.panel')

@section('titulo', 'Nueva Categoria | Incidra')

@section('titulo-pagina', 'Nueva Categoria')

@section('contenido-panel')

    <section class="pagina-cabecera">

        <a href="{{ route('categorias.index') }}"
            class="enlace-volver">

            ← Volver a categorias

        </a>

        <span class="pagina-etiqueta">
            ADMINISTRACIÓN
        </span>

        <h1 class="pagina-titulo">
            Nueva Categoria
        </h1>

        <p class="pagina-descripcion">
            Registra una nueva clasificación
        </p>

    </section>

    <section class="tarjeta tarjeta-formulario">

        <div class="tarjeta-cabecera">

            <h2 class="tarjeta-titulo">
                Información de la categoria
            </h2>

            <p class="tarjeta-descripcion">
                Completa los datos generales
            </p>

        </div>

        <form
            action="{{ route('categorias.store') }}"
            method="POST"
            class="formulario-modulo">

            @csrf

            @include('categorias.formulario')

            <p class="formulario-ayuda">
                La categoria se registrará como activo
            </p>

            <div class="formulario-acciones">

                <a href="{{ route('categorias.index') }}"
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