@props([
    'titulo',
    'valor',
    'icono',
    'variante' => 'primaria'
])

<article class="estadistica">

    <div class="estadistica-icono estadistica-{{ $variante }}">

        <i data-lucide="{{ $icono }}"></i>

    </div>

    <span class="estadistica-titulo">
        {{ $titulo }}
    </span>

    <strong class="estadistica-valor">
        {{ $valor }}
    </strong>

</article>