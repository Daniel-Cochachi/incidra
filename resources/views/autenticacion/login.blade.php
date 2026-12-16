@extends('layouts.app')

@section('titulo', 'Iniciar sesión | Incidra')

@section('contenido')

<main class="autenticacion">

    <section class="autenticacion-presentacion">

        <div class="marca">
            incidra
        </div>

        <div class="presentacion-contenido">

            <span class="presentacion-etiqueta">
                IT SERVICE DESK
            </span>

            <h1 class="presentacion-titulo">
                Sistema de
                Gestion de incidencias
            </h1>

            <p class="presentacion-descripcion">
                Gestiona el soporte de tu empresa
                desde un único espacio de trabajo.
                Organiza, asigna y resuelve incidencias.
            </p>

        </div>

        <footer class="presentacion-pie">
            © {{ date('Y') }} Incidra.
            Gestión inteligente de soporte.
        </footer>

    </section>

    <section class="autenticacion-acceso">

        <div class="acceso-contenedor">

            <span class="acceso-etiqueta">
                BIENVENIDO A INCIDRA
            </span>

            <h2 class="acceso-titulo">
                Inicia sesión
            </h2>

            <p class="acceso-descripcion">
                Introduce tus credenciales para acceder
                a tu espacio de trabajo.
            </p>

            <form
                class="acceso-formulario"
                action="{{ route('login.iniciar') }}"
                method="POST">

                @csrf

                <div class="campo">

                    <label for="email"
                        class="campo-etiqueta">

                        Correo electrónico

                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nombre@empresa.com"
                        autocomplete="username"
                        class="campo-entrada
                        @error('email') campo-invalido @enderror"
                        required>

                    @error('email')
                        <span class="campo-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <div class="campo">

                    <label for="password"
                        class="campo-etiqueta">

                        Contraseña

                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Introduce tu contraseña"
                        autocomplete="current-password"
                        class="campo-entrada
                        @error('password') campo-invalido @enderror"
                        required>

                    @error('password')
                        <span class="campo-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <button
                    type="submit"
                    class="boton boton-primario boton-completo">

                    Iniciar sesión

                    <span aria-hidden="true">→</span>

                </button>

            </form>

            <p class="acceso-pie">
                Plataforma de soporte empresarial
            </p>

        </div>

    </section>

</main>

@endsection