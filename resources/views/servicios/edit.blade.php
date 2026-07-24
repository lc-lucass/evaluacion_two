<!DOCTYPE html>
<html>
<head>
    <title>Editar Servicio</title>
</head>
<body>

<h1>Editar Servicio</h1>

<form action="{{ route('servicios.update', $servicio) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ $servicio->nombre }}">

    <br><br>

    <label>Descripción:</label>
    <textarea name="descripcion">{{ $servicio->descripcion }}</textarea>

    <br><br>

    <label>Precio:</label>
    <input 
        type="number" 
        step="0.01" 
        name="precio" 
        value="{{ $servicio->precio }}"
    >

    <br><br>

    <label>Duración estimada:</label>
    <input 
        type="number" 
        name="duracion_estimada" 
        value="{{ $servicio->duracion_estimada }}"
    >

    <br><br>

    <label>Estado:</label>

    <select name="estado">

        <option value="Activo" 
            {{ $servicio->estado == 'Activo' ? 'selected' : '' }}>
            Activo
        </option>

        <option value="Inactivo"
            {{ $servicio->estado == 'Inactivo' ? 'selected' : '' }}>
            Inactivo
        </option>

    </select>

    <br><br>

    <button type="submit">
        Actualizar Servicio
    </button>

</form>


<a href="{{ route('servicios.index') }}">
    Volver
</a>

</body>
</html>