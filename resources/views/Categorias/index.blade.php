@extends('layouts.panel')

@section('titulo', 'Categorias | Incidra')

@section('titulo-pagina', 'Categorias')

@section('contenido-panel')

    <section class="pagina-cabecera pagina-cabecera-acciones">

        <div>

            <span class="pagina-etiqueta">
                ADMINISTRACIÓN
            </span>

            <h1 class="pagina-titulo">
                Categorias
            </h1>

            <p class="pagina-descripcion">
                Gestiona la clasificación de las incidencias de tu empresa
            </p>

        </div>

        <a href="{{ route('categorias.create') }}" class="boton boton-primario">

            + Nueva Categoria

        </a>

    </section>
    <section class="estadisticas-grid estadisticas-grid-tres">

        <x-tarjeta-estadistica titulo="Total de categorías" :valor="$estadisticas['total']" icono="layers" variante="primaria" />

        <x-tarjeta-estadistica titulo="Categorías activas" :valor="$estadisticas['activos']" icono="circle-check" variante="verde" />

        <x-tarjeta-estadistica titulo="Categorías inactivas" :valor="$estadisticas['inactivos']" icono="power" variante="neutra" />

    </section>
    <section class="tarjeta">

        <form action="{{ route('categorias.index') }}" method="GET" class="barra-filtros">

            <div class="campo filtro-busqueda">

                <label for="buscar" class="campo-etiqueta">
                    Buscar categorias
                </label>

                <input type="search" id="buscar" name="buscar" class="campo-entrada" placeholder="Buscar por nombre..."
                    value="{{ $buscar }}">

            </div>

            <div class="campo">

                <label for="estado" class="campo-etiqueta">
                    Estado
                </label>

                <select name="estado" id="estado" class="campo-entrada">

                    <option value="">
                        Todos los estados
                    </option>

                    <option value="activo" @selected($estado === 'activo')>
                        Activos
                    </option>

                    <option value="inactivo" @selected($estado === 'inactivo')>
                        Inactivos
                    </option>

                </select>

            </div>

            <button type="submit" class="boton boton-primario">
                Filtrar
            </button>

            <a href="{{ route('categorias.index') }}" class="boton boton-secundario">
                Limpiar
            </a>

        </form>

        <div class="tabla-contenedor">

            <table class="tabla">

                <thead>
                    <tr>
                        <th>Categoria</th>
                        <th>Tickets</th>
                        <th>Estado</th>
                        <th>Fecha de registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categorias as $categoria)
                        <tr>

                            <td>

                                <div class="categoria-identidad">

                                    <div class="categoria-icono">
                                        <i data-lucide="layers"></i>
                                    </div>

                                    <div>
                                        <p class="tabla-texto">
                                            {{ $categoria->nombre }}
                                        </p>

                                        <span class="tabla-secundario">
                                            {{ $categoria->descripcion ?? 'Sin descripción' }}
                                        </span>
                                    </div>

                                </div>

                            </td>

                            <td>
                                {{ $categoria->tickets_count }}
                            </td>

                            <td>

                                <span
                                    class="indicador
                                    {{ $categoria->activo ? 'indicador-activo' : 'indicador-inactivo' }}">

                                    <span class="indicador-punto"></span>

                                    {{ $categoria->activo ? 'Activo' : 'Inactivo' }}

                                </span>

                            </td>

                            <td class="tabla-fecha">
                                {{ $categoria->created_at->format('d/m/Y') }}
                            </td>

                            <td>

                                <div class="tabla-acciones">

                                    <a href="{{ route('categorias.edit', $categoria) }}" class="boton-icono"
                                        title="Editar categoria" aria-label="Editar categoria">

                                        <i data-lucide="pencil"></i>

                                    </a>

                                    <form action="{{ route('categorias.estado', $categoria) }}" method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="activo" value="{{ $categoria->activo ? 0 : 1 }}">

                                        <button type="submit"
                                            class="boton-icono
                {{ $categoria->activo ? 'boton-desactivar' : 'boton-activar' }}"
                                            title="{{ $categoria->activo ? 'Desactivar categoria' : 'Activar categoria' }}"
                                            aria-label="{{ $categoria->activo ? 'Desactivar categoria' : 'Activar categoria' }}">

                                            <i data-lucide="power"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">

                                <div class="estado-vacio">

                                    <i data-lucide="layers"></i>

                                    <h3 class="estado-vacio-titulo">
                                        No se encontraron categorias
                                    </h3>

                                    <p class="estado-vacio-descripcion">
                                        Prueba con otros filtros de búsqueda.
                                    </p>

                                </div>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>
        <x-paginacion :paginador="$categorias" />

    </section>

@endsection
