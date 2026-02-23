<!DOCTYPE html>
<html>
<head>
    <title>Añadir pelicula</title>
</head>
<body>
    <h1>Añadir pelicula</h1>

    <form action="{{route('movies.store')}}" method="POST">
        @csrf

        <p>
            <label>Título:</label>
            <br>
            <input type="text" name="titulo" required>
        </p>

        <p>
            <label>Director:</label>
            <br>
            <input type="text" name="director" required>
        </p>

        <p>
            <label>Año:</label>
            <br>
            <input type="number" name="anio" required>
        </p>

        <p>
            <label>Genero:</label>
            <br>
            <input type="text" name="genero" required>
        </p>

        <p>
            <label>Duracion:</label>
            <br>
            <input type="number" name="duracion" required>
        </p>

        <p>
            <label>Sinopsis:</label>
            <br>
            <textarea name="synopsis" rows="5" cols="40" required></textarea>
        </p>

        <button type="submit">Guardar pelicula</button>
    </form>

    <p>
        <a href="{{ route('movies.index') }}">Cancelar y volver</a>
    </p>

</body>
</html>
