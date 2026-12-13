@extends('layouts.app')

@section('titulo', 'Panel principal | Incidra')

@section('contenido')

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand"
            href="{{ route('dashboard') }}">
            Incidra
        </a>

        <form action="{{ route('logout') }}"
            method="POST">

            @csrf

            <button type="submit"
                class="btn btn-outline-light btn-sm">
                Cerrar sesión
            </button>

        </form>

    </div>

</nav>

<main class="container py-5">

    <h2>
        Bienvenido, {{ auth()->user()->nombre }}
    </h2>

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body">

            <p>
                <strong>Correo:</strong>
                {{ auth()->user()->email }}
            </p>

            <p>
                <strong>Rol:</strong>
                {{ ucfirst(auth()->user()->rol->value) }}
            </p>

            <p>
                <strong>Departamento:</strong>
                {{ auth()->user()->departamento?->nombre
                    ?? 'Sin departamento' }}
            </p>

        </div>

    </div>

</main>

@endsection