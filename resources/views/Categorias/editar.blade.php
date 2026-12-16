@extends('layouts.panel')

@section('titulo', 'Editar Categoria | Incidra')

@section('titulo-pagina', 'Editar Categoria')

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
            Editar categoria
        </h1>

        <p class="pagina-descripcion">
            Actualiza la información de la categoria.
        </p>

    </section>

    <section class="tarjeta tarjeta-formulario">

        <div class="tarjeta-cabecera">

            <h2 class="tarjeta-titulo">
                Información de la categoria
            </h2>

            <p class="tarjeta-descripcion">
                Modifica los datos de {{ $categoria->nombre }}.
            </p>

        </div>

        <form
            action="{{ route('categorias.update', $categoria) }}"
            method="POST"
            class="formulario-modulo">

            @csrf
            @method('PUT')

            @include('categorias.formulario')

            <div class="formulario-acciones">

                <a href="{{ route('categorias.index') }}"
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