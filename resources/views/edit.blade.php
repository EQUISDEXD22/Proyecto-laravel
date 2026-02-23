<!DOCTYPE html>
<html>
<head>
    <title>Editar pelicula</title>
</head>
<body>
<h1>Editar pelicula: {{$movie->titulo}}</h1>

<form action="{{ route('movies.update', $movie->id) }}" method="POST">
    @csrf
    @method('PUT') <p>
        <label>Título:</label><br>
        <input type="text" name="titulo" value="{{$movie->titulo}}" required>
    </p>

    <p>
        <label>Director:</label><br>
        <input type="text" name="director" value="{{$movie->director}}" required>
    </p>

    <p>
        <label>Año:</label><br>
        <input type="number" name="anio" value="{{$movie->anio}}" required>
    </p>

    <p>
        <label>Género:</label><br>
        <input type="text" name="genero" value="{{$movie->genero}}" required>
    </p>

    <p>
        <label>Duración (en minutos):</label><br>
        <input type="number" name="duracion" value="{{$movie->duracion}}" required>
    </p>

    <p>
        <label>Sinopsis:</label><br>
        <textarea name="synopsis" rows="5" cols="40" required>{{$movie->synopsis}}</textarea>
    </p>

    <button type="submit">Actualizar</button>
</form>

<p>
    <a href="{{route('movies.index')}}">Volver</a>
</p>
</body>
</html>
