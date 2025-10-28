<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jugadores</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
            background-color: #f7f7f7;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 0.6rem;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>

    <h1>Listado de Jugadores</h1>
    <!--Vista para ver a los jugadores si existen en la BBDD  -->
    @if(count($jugadores) > 0 )
    <table>
        <thead>
            <tr>
                <th>Nombre completo</th>
                <th>Posición </th>
                <th>Dorsal</th>
                <th>Código de barras</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jugadores as $jugador)
            <tr>
                <td>{{$jugador['nombre']}}, {{$jugador['apellidos']}}</td>
                <td>{{$jugador['posicion']}}</td>
                <td>{{$jugador['dorsal']}}</td>
                <td>{{$jugador['barcode']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p> no hay jugadores aún </p>
    @endif

</body>
</html>
