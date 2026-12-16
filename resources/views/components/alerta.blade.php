@props([
    'tipo' => 'exito',
    'mensaje'
])

<div class="alerta alerta-{{ $tipo }}"
    role="status">

    <i data-lucide="circle-check"></i>

    <span>{{ $mensaje }}</span>

</div>