<!DOCTYPE html>
<html>
<head>
    <title>Cartelera de peliculas</title>
</head>
<body>
    <h1>Listado peliculas</h1>

    @if(auth()->check() && auth()->user()->role == 'admin')
        <p>
            <a href="{{route('movies.create')}}"><b>[Añadir pelicula]</b></a>
        </p>
    @endif

    <hr>
    <table border="1">
        <table>
        <tr>
            <th>Título</th>
            <th>Director</th>
            <th>Año</th>
            <th>Acciones</th>
        </tr>
        </table>
        <table>
        @forelse($movies as $movie)
            <tr>
                <td>{{$movie->titulo}}</td>
                <td>{{$movie->director}}</td>
                <td>{{$movie->anio}}</td>
                <td>
                    <a href="{{route('movies.show', $movie->id)}}">Detalles</a>
                </td>
                <td>
                    <form action="{{ route('movies.destroy', $movie->id) }}" method="POST" onsubmit="return confirm('Quieres borrarla?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Borrar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No hay películas aun</td>
            </tr>
        @endforelse
        </table>
    </table>
    <div>
        {{ $movies->links() }}
    </div>
</body>
</html>
