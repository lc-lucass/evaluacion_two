<!DOCTYPE html>
<html>
<head>
    <title>Detalle del Servicio</title>
</head>
<body>

<h1>Detalle del Servicio</h1>

<p>
    <strong>Nombre:</strong>
    {{ $servicio->nombre }}
</p>

<p>
    <strong>Descripción:</strong>
    {{ $servicio->descripcion }}
</p>

<p>
    <strong>Precio:</strong>
    {{ $servicio->precio }}
</p>

<p>
    <strong>Duración:</strong>
    {{ $servicio->duracion_estimada }} minutos
</p>

<p>
    <strong>Estado:</strong>
    {{ $servicio->estado }}
</p>

<p>
    <strong>Creado:</strong>
    {{ $servicio->created_at }}
</p>

<a href="{{ route('servicios.index') }}">
    Volver
</a>

<a href="{{ route('servicios.edit', $servicio) }}">
    Editar
</a>

</body>
</html>