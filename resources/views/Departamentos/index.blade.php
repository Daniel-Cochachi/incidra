@extends('layouts.panel')

@section('titulo', 'Departamentos | Incidra')

@section('titulo-pagina', 'Departamentos')

@section('contenido-panel')

    <section class="pagina-cabecera pagina-cabecera-acciones">

        <div>

            <span class="pagina-etiqueta">
                ADMINISTRACIÓN
            </span>

            <h1 class="pagina-titulo">
                Departamentos
            </h1>

            <p class="pagina-descripcion">
                Gestiona las áreas de trabajo de tu empresa
            </p>

        </div>

        <a href="{{ route('departamentos.create') }}" class="boton boton-primario">

            + Nuevo departamento

        </a>

    </section>

    <section class="tarjeta">

        <form action="{{ route('departamentos.index') }}" method="GET" class="barra-filtros">

            <div class="campo filtro-busqueda">

                <label for="buscar" class="campo-etiqueta">
                    Buscar departamento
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

            <a href="{{ route('departamentos.index') }}" class="boton boton-secundario">
                Limpiar
            </a>

        </form>

        <div class="tabla-contenedor">

            <table class="tabla">

                <thead>
                    <tr>
                        <th>Departamento</th>
                        <th>Usuarios</th>
                        <th>Estado</th>
                        <th>Fecha de registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($departamentos as $departamento)
                        <tr>

                            <td>

                                <div class="departamento-identidad">

                                    <div class="departamento-icono">
                                        <i data-lucide="building-2"></i>
                                    </div>

                                    <div>
                                        <p class="tabla-texto">
                                            {{ $departamento->nombre }}
                                        </p>

                                        <span class="tabla-secundario">
                                            {{ $departamento->descripcion ?? 'Sin descripción' }}
                                        </span>
                                    </div>

                                </div>

                            </td>

                            <td>
                                {{ $departamento->usuarios_count }}
                            </td>

                            <td>

                                <span
                                    class="indicador
                                    {{ $departamento->activo ? 'indicador-activo' : 'indicador-inactivo' }}">

                                    <span class="indicador-punto"></span>

                                    {{ $departamento->activo ? 'Activo' : 'Inactivo' }}

                                </span>

                            </td>

                            <td class="tabla-fecha">
                                {{ $departamento->created_at->format('d/m/Y') }}
                            </td>

                            <td>

                                <div class="tabla-acciones">

                                    <a href="{{ route('departamentos.edit', $departamento) }}" class="boton-icono"
                                        title="Editar departamento" aria-label="Editar departamento">

                                        <i data-lucide="pencil"></i>

                                    </a>

                                    <form action="{{ route('departamentos.estado', $departamento) }}" method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="activo" value="{{ $departamento->activo ? 0 : 1 }}">

                                        <button type="submit"
                                            class="boton-icono
                {{ $departamento->activo ? 'boton-desactivar' : 'boton-activar' }}"
                                            title="{{ $departamento->activo ? 'Desactivar departamento' : 'Activar departamento' }}"
                                            aria-label="{{ $departamento->activo ? 'Desactivar departamento' : 'Activar departamento' }}">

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

                                    <i data-lucide="building-2"></i>

                                    <h3 class="estado-vacio-titulo">
                                        No se encontraron departamentos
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
        <x-paginacion :paginador="$departamentos" />

    </section>

@endsection
