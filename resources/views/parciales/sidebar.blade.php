<aside class="sidebar">

    <a href="{{ route('dashboard') }}" class="sidebar-marca">

        <i data-lucide="ticket"></i>

        <span class="marca-texto">
            incidra
        </span>

    </a>

    <nav class="sidebar-navegacion">

        <div class="menu-grupo">

            <span class="menu-etiqueta">
                ESPACIO DE TRABAJO
            </span>

            <a href="{{ route('dashboard') }}"
                class="menu-enlace
                {{ request()->routeIs('dashboard') ? 'activo' : '' }}">

                <i data-lucide="layout-dashboard"></i>

                Panel general

            </a>

            <span class="menu-enlace pendiente" aria-disabled="true">

                <i data-lucide="ticket"></i>

                Mis incidencias

            </span>

            @if (auth()->user()->rol === \App\Enums\RolUsuario::TECNICO)
                <span class="menu-enlace pendiente" aria-disabled="true">

                    <i data-lucide="clipboard-list"></i>

                    Tickets asignados

                </span>
            @endif

        </div>

        @if (auth()->user()->rol === \App\Enums\RolUsuario::ADMINISTRADOR)
            <div class="menu-grupo">

                <span class="menu-etiqueta">
                    ADMINISTRACIÓN
                </span>

                <span class="menu-enlace pendiente" aria-disabled="true">

                    <i data-lucide="inbox"></i>

                    Todos los tickets

                </span>

                <span class="menu-enlace pendiente" aria-disabled="true">

                    <i data-lucide="users"></i>

                    Usuarios

                </span>

                <a href="{{ route('departamentos.index') }}"
                    class="menu-enlace
    {{ request()->routeIs('departamentos.*') ? 'activo' : '' }}">

                    <i data-lucide="building-2"></i>

                    Departamentos

                </a>

                <a href="{{ route('categorias.index') }}"
                    class="menu-enlace
    {{ request()->routeIs('categorias.*') ? 'activo' : '' }}">

                    <i data-lucide="building-2"></i>

                    Categorias

                </a>

                <span class="menu-enlace pendiente" aria-disabled="true">

                    <i data-lucide="chart-no-axes-combined"></i>

                    Reportes

                </span>

            </div>
        @endif

    </nav>

    <div class="sidebar-pie">

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="boton-salir">

                <i data-lucide="log-out"></i>

                Cerrar sesión

            </button>

        </form>

    </div>

</aside>
