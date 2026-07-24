<!DOCTYPE html>
<html>
<head>
    <title>Crear Servicio</title>
</head>
<body>

<h1>Crear Servicio</h1>

<form action="{{ route('servicios.store') }}" method="POST">

    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre">

    <br><br>

    <label>Descripción:</label>
    <textarea name="descripcion"></textarea>

    <br><br>

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio">

    <br><br>

    <label>Duración estimada (minutos):</label>
    <input type="number" name="duracion_estimada">

    <br><br>

    <label>Estado:</label>
    <select name="estado">
        <option value="Activo">Activo</option>
        <option value="Inactivo">Inactivo</option>
    </select>

    <br><br>

    <button type="submit">
        Guardar Servicio
    </button>

</form>

<a href="{{ route('servicios.index') }}">
    Volver
</a>

</body>
</html>