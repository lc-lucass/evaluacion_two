<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Iniciar sesión</h2>

<form action="{{ route('login') }}" method="POST">
    @csrf

    <label>Correo</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Contraseña</label><br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Ingresar</button>

</form>

@if($errors->any())
    <p style="color:red">
        {{ $errors->first() }}
    </p>
@endif

</body>
</html>