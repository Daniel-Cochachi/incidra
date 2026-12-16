<div class="campo">

    <label for="nombre" class="campo-etiqueta">
        Nombre de la categoria *
    </label>

    <input
        type="text"
        id="nombre"
        name="nombre"
        class="campo-entrada
            @error('nombre') campo-invalido @enderror"
        value="{{ old('nombre', $categoria->nombre ?? '') }}"
        placeholder="Ej. Software y Aplicaciones"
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
        placeholder="Describe las funciones de esta categoria..."
    >{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>

    @error('descripcion')
        <span class="campo-error">
            {{ $message }}
        </span>
    @enderror

</div>