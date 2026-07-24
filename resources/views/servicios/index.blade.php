<!DOCTYPE html>
<html>
<head>
    <title>Servicios</title>
</head>
<body>

<h1>Lista de Servicios</h1>

<a href="{{ route('servicios.create') }}">
    Crear Servicio
</a>

<table border="1">
    <tr>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Duración</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    @foreach($servicios as $servicio)

    <tr>
        <td>{{ $servicio->nombre }}</td>
        <td>{{ $servicio->precio }}</td>
        <td>{{ $servicio->duracion_estimada }} minutos</td>
        <td>{{ $servicio->estado }}</td>

        <td>
            <a href="{{ route('servicios.show', $servicio) }}">
                Ver
            </a>

            <a href="{{ route('servicios.edit', $servicio) }}">
                Editar
            </a>

            <form action="{{ route('servicios.destroy', $servicio) }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit">
                    Eliminar
                </button>
            </form>
        </td>
    </tr>

    @endforeach

</table>

</body>
</html>