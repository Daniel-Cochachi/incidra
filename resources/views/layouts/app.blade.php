<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'Incidra')</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-light">

    @yield('contenido')

</body>

</html>