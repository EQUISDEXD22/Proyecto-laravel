<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
</head>
<body>
    <h1>Crear nueva cuenta</h1>

    @if ($errors->any())

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{route('register')}}">
        @csrf
        <p>
            <label>Nombre:</label><br>
            <input type="text" name="name" value="{{old('name')}}" required>
        </p>

        <p>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{old('email')}}" required>
        </p>

        <p>
            <label>Contraseña:</label><br>
            <input type="password" name="password" required>
        </p>

        <p>
            <label>Confirmar Contraseña:</label><br>
            <input type="password" name="password_confirmation" required>
        </p>

        <button type="submit">Registrarse</button>
    </form>

    <p>¿Crear cuenta? <a href="{{route('login')}}">Inicia sesión</a></p>
    <p><a href="{{route('movies.index')}}">Inicio</a></p>
</body>
</html>
