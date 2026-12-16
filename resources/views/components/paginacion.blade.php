@props(['paginador'])

@if($paginador->hasPages())

    <div class="paginacion">

        <span class="paginacion-informacion">

            Mostrando {{ $paginador->firstItem() }}
            - {{ $paginador->lastItem() }}
            de {{ $paginador->total() }} registros

        </span>

        <nav class="paginacion-controles"
            aria-label="Paginación">

            @if($paginador->onFirstPage())

                <span class="paginacion-enlace deshabilitado">
                    Anterior
                </span>

            @else

                <a href="{{ $paginador->previousPageUrl() }}"
                    class="paginacion-enlace">
                    Anterior
                </a>

            @endif

            <span class="paginacion-actual">
                {{ $paginador->currentPage() }}
                / {{ $paginador->lastPage() }}
            </span>

            @if($paginador->hasMorePages())

                <a href="{{ $paginador->nextPageUrl() }}"
                    class="paginacion-enlace">
                    Siguiente
                </a>

            @else

                <span class="paginacion-enlace deshabilitado">
                    Siguiente
                </span>

            @endif

        </nav>

    </div>

@endif