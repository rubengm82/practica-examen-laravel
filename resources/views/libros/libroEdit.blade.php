<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Libro Edit</title>
</head>
<body>
    <h2>EDITAR LIBRO</h2>

    <form action="{{ route('libros.update', $libro) }}" method="post">
        @csrf
        @method('PUT')

        <input type="text" name="nombre" id="nombre_id" value="{{ $libro->nombre }}">
        <span>Nombre Libro</span>
        <br>
        <br>
        <input type="number" name="paginas" id="paginas_id" min='0' value="{{ $libro->paginas }}">
        <span>Páginas Libro</span>
        <br>
        <br>
        <input type="submit" value="Actualizar">
    </form>

    <p>
        <a href="{{ route('bibliotecas.index') }}">Volver</a>
    </p>

    @if (session('success'))
        <p style="color: green">Libro actualizado con exito!</p>
    @endif

    </form>
</body>
</html>