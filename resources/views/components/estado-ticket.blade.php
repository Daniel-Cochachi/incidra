@props(['estado'])

<span class="indicador indicador-{{ $estado->value }}">

    <span class="indicador-punto"></span>

    {{ ucfirst(str_replace('_', ' ', $estado->value)) }}

</span>