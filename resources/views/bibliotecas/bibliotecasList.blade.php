<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bibliotecas</title>
</head>
<body>
    <h2>BIBLIOTECAS</h2>
    <div style="display: flex; justify-content: space-around;">


        @foreach ($bibliotecas as $biblioteca)
            <div>
                <h2>{{ $biblioteca->nombre }}</h2>
                <table border='1' style='border-collapse: collapse'>
                    <tr>
                        <th>Libro</th>
                        <th>Páginas</th>
                        <th>Acciones</th>
                    </tr>
                    @foreach ($biblioteca->libros as $libro)
                        <tr>
                            <td>{{ $libro->nombre}}</td>
                            <td>{{ $libro->paginas}}</td>
                            <td>
                                <a href="{{ route('libros.show', $libro) }}">Ver</a><br>
                               <a href="{{ route('libros.edit', $libro) }}">Editar</a><br>
                                <form action="{{ route('libros.destroy', $libro) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                
                                    <input type="submit" value="Borrar">
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @endforeach


        {{-- <div>
            <h2>{{ $bibliotecas->first()->nombre }}</h2>
            <table border='1' style='border-collapse: collapse'>
                <tr>
                    <th>Libro</th>
                    <th>Páginas</th>
                    <th>Acciones</th>
                </tr>
                <tr>
                    <td>El mundo</td>
                    <td>600</td>
                    <td>
                        <a href="">Ver</a>
                        <a href="">Editar</a>
                        <a href="">Borrar</a>
                    </td>
                </tr>
                <tr>
                    <td>El coche</td>
                    <td>200</td>
                    <td>
                        <a href="">Ver</a>
                        <a href="">Editar</a>
                        <a href="">Borrar</a>
                    </td>
                </tr>
                <tr>
                    <td>El tren</td>
                    <td>100</td>
                    <td>
                        <a href="">Ver</a>
                        <a href="">Editar</a>
                        <a href="">Borrar</a>
                    </td>
                </tr>
            </table>
        </div>
        <div>
            <h2>{{ $bibliotecas->last()->nombre }}</h2>
            <table border='1' style='border-collapse: collapse'>
                <tr>
                    <th>Libro</th>
                    <th>Páginas</th>
                    <th>Acciones</th>
                </tr>
                <tr>
                    <td>El avión</td>
                    <td>500</td>
                    <td>
                        <a href="">Ver</a>
                        <a href="">Editar</a>
                        <a href="">Borrar</a>
                    </td>
                </tr>
                <tr>
                    <td>El barco</td>
                    <td>400</td>
                    <td>
                        <a href="">Ver</a>
                        <a href="">Editar</a>
                        <a href="">Borrar</a>
                    </td>
                </tr>
            </table>
        </div> --}}


    </div>

    <br><br><br>
    <a href="{{ url('/') }}">Volver al Menú</a>
</body>
</html>