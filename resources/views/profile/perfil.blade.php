<!DOCTYPE html>
<html>
<head>
    <title>Mi perfil</title>
</head>
<body>
    <h1>{{$user->name}}</h1>
    <p><b>Email:</b> {{$user->email}}</p>
    <p><b>Rol:</b> {{$user->role}}</p>

    <hr>

    <h2>Mis peliculas</h2>
    @if($movies->count() > 0)
        <ul>
            @foreach($movies as $movie)
                <li>{{ $movie->titulo }} ({{ $movie->anio }}) - <a href="{{ route('movies.show', $movie->id) }}">Ver</a></li>
            @endforeach
        </ul>
    @else
        <p>No has subido ninguna pelicula.</p>
    @endif

    <p><a href="{{ route('movies.index') }}">Volver al inicio</a></p>
</body>
</html>
