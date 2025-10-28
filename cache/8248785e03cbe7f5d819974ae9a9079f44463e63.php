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
    <?php if(count($jugadores) > 0 ): ?>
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
            <?php $__currentLoopData = $jugadores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jugador): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($jugador['nombre']); ?>, <?php echo e($jugador['apellidos']); ?></td>
                <td><?php echo e($jugador['posicion']); ?></td>
                <td><?php echo e($jugador['dorsal']); ?></td>
                <td><?php echo e($jugador['barcode']); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php else: ?>
    <p> no hay jugadores aún </p>
    <?php endif; ?>

</body>
</html>
