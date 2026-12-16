<div class="campo">

    <label for="nombre" class="campo-etiqueta">
        Nombre del departamento *
    </label>

    <input
        type="text"
        id="nombre"
        name="nombre"
        class="campo-entrada
            @error('nombre') campo-invalido @enderror"
        value="{{ old('nombre', $departamento->nombre ?? '') }}"
        placeholder="Ej. Compras"
        maxlength="100"
        required
    >

    @error('nombre')
        <span class="campo-error">
            {{ $message }}
        </span>
    @enderror

</div>

<div class="campo">

    <label for="descripcion" class="campo-etiqueta">
        Descripción
    </label>

    <textarea
        id="descripcion"
        name="descripcion"
        class="campo-entrada
            @error('descripcion') campo-invalido @enderror"
        rows="5"
        maxlength="1000"
        placeholder="Describe las funciones de este departamento..."
    >{{ old('descripcion', $departamento->descripcion ?? '') }}</textarea>

    @error('descripcion')
        <span class="campo-error">
            {{ $message }}
        </span>
    @enderror

</div>