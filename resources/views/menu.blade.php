<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Menu</title>
</head>
<body>
    <h2>Menú</h2>
    <p>
        <a href="{{ route('bibliotecas.index') }}">Ir a Bibliotecas</a>
    </p>
    <p>
        <a href="{{ route('libros.create') }}">Añadir libro a Biblioteca</a>
    </p>
</body>
</html>