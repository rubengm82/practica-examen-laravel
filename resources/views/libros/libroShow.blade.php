<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Libro Show</title>
</head>
<body>
    <h2>DETALLE LIBRO</h2>
    <p>Nombre del libro: {{ $libro-> nombre}}</p>
    <p>Páginas: {{ $libro->paginas}}</p>
    <p>Biblioteca: {{ $libro->biblioteca->nombre}}</p>

    <p>
        <a href="{{ route('bibliotecas.index') }}">Volver</a>
    </p>
</body>
</html>