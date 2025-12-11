<?php
require_once "conexion.php";
$conexion = conectarBaseDatos();

$resultado = $conexion->query("SELECT * FROM contactos ORDER BY fecha_creacion DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Contactos</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1 style="text-align:center;">Agenda de Contactos</h1>

<p style="text-align:center;">
    <a href="nuevo.php" class="btn btn-primary">➕ Agregar Contacto</a>
</p>

<table>
    <tr>
        <th>Nombre</th>
        <th>Teléfono</th>
        <th>Email</th>
        <th>Dirección</th>
        <th>Acciones</th>
    </tr>

    <?php while ($fila = $resultado->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($fila['nombre']) ?></td>
        <td><?= htmlspecialchars($fila['telefono']) ?></td>
        <td><?= htmlspecialchars($fila['email']) ?></td>
        <td><?= htmlspecialchars($fila['direccion']) ?></td>
        <td>
            <a href="editar.php?id=<?= $fila['contacto_id'] ?>" class="btn btn-secondary">✏ Editar</a>
            <a href="eliminar.php?id=<?= $fila['contacto_id'] ?>" class="btn btn-danger"
               onclick="return confirm('¿Seguro que deseas eliminarlo?');">🗑 Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
