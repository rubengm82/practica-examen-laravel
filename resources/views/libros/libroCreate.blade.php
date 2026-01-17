<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Libro Crear</title>
</head>
<body>
    <h2>CREAR LIBRO</h2>

    <form action="{{ route('libros.store') }}" method="post">
        @csrf
        @method('POST')

        <input type="text" name="nombre" id="nombre_id" value="{{ old('nombre') }}">
        <span>Nombre Libro</span>
        <br>
        <br>
        <input type="number" name="paginas" id="paginas_id" min='0' value="{{ old('paginas') }}">
        <span>Páginas Libro</span>
        <br>
        <br>
        <select name="biblioteca_id" id="biblioteca_id">
            @foreach ($bibliotecas as $biblioteca)
                <option value="{{ $biblioteca->id }}">{{ $biblioteca->nombre }}</option>
            @endforeach
        </select>
        <input type="submit" value="Crear">
    </form>

    <p>
        <a href="{{ url('/') }}">Volver al Menú</a>
    </p>

    @if (session('success'))
        <p style="color: green">Libro actualizado con exito!</p>
    @endif

    </form>
</body>
</html>