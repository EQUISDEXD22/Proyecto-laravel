<!DOCTYPE html>
<html>
<head>
    <title>Detalles: {{$movie->titulo}}</title>
</head>
<body>
    <h1>{{$movie->titulo}}</h1>

    <ul>
        <li><b>Director:</b> {{$movie->director}}</li>
        <li><b>Año:</b> {{$movie->anio}}</li>
        <li><b>Género:</b> {{$movie->genero}}</li>
        <li><b>Duración:</b> {{$movie->duracion}} min</li>
        <li><b>Rating actual:</b> {{$movie->rating}} / 5</li>
    </ul>

    <h3>Sinopsis:</h3>
    <p>{{ $movie->synopsis }}</p>

    <hr>

    <h3>Puntuaciones</h3>
    @auth
        <form action="{{route('ratings.store')}}" method="POST">
            @csrf
            <input type="hidden" name="movie_id" value="{{$movie->id}}">

            <label>Puntuacion:</label>
            <select name="puntuacion">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>

            <button type="submit">Votar</button>
        </form>
    @else
        <p><a href="{{route('login')}}">Solo se puede votar con una sesion iniciada</a></p>
    @endauth

    <p><b>Rating:</b> {{$movie->rating}} / 5</p>
    <p>
        <a href="{{route('movies.index')}}">Volver</a>
    </p>

    @if(auth()->check() && auth()->user()->role == 'admin')
        <p>
            <a href="{{route('movies.edit', $movie->id)}}">Editar pelicula</a>
        </p>
    @endif

    <hr>
    <h3>Comentarios:</h3>

    @auth
        <form action="{{route('reviews.store')}}" method="POST">
            @csrf
            <input type="hidden" name="movie_id" value="{{$movie->id}}">
            <textarea name="comentario" required></textarea><br>
            <button type="submit">Comentar</button>
        </form>
    @endauth

    <ul>
        @forelse($movie->reviews as $review)
            <li>
                <b>{{$review->user->name}}:</b>
                {{$review->comentario}}
                <small>({{$review->created_at->format('d/m/Y')}})</small>
            </li>
        @empty
            <li>Esta pelicula no tiene comentarios</li>
        @endforelse
    </ul>
</body>
</html>
