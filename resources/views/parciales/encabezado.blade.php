@php
    $usuario = auth()->user();

    $nombreRol = match ($usuario->rol) {
        \App\Enums\RolUsuario::ADMINISTRADOR => 'Administrador',
        \App\Enums\RolUsuario::TECNICO => 'Técnico',
        \App\Enums\RolUsuario::EMPLEADO => 'Empleado',
    };
@endphp

<header class="encabezado-panel">

    <div class="encabezado-ruta">

        <span>Espacio de trabajo</span>

        <span>/</span>

        <strong>
            @yield('titulo-pagina', 'Inicio')
        </strong>

    </div>

    <div class="perfil-usuario">

        <div class="perfil-avatar">
            {{ mb_strtoupper(mb_substr($usuario->nombre, 0, 1)) }}
        </div>

        <div class="perfil-informacion">

            <span class="perfil-nombre">
                {{ $usuario->nombre }}
            </span>

            <span class="perfil-rol">
                {{ $nombreRol }}
            </span>

        </div>

    </div>

</header>