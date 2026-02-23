<!DOCTYPE html>
<html>
<head>
    <title>Iniciar sesión</title>
</head>
<body>
    <h1>Login</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{route('login')}}">
        @csrf
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{old('email')}}" required>
        </p>

        <p>
            <label>Contraseña:</label><br>
            <input type="password" name="password" required>
        </p>

        <button type="submit">Entrar</button>
    </form>

    <p>¿Crear cuenta? <a href="{{route('register')}}">Regístrar</a></p>
    <p><a href="{{route('movies.index')}}">Inicio</a></p>
</body>
</html>
