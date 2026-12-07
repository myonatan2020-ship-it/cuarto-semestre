<?php
include "../config/conexion.php";
include "../CRUD/includes/header.php";
?>

<a href="crear.php" class="boton">nuevo Alumno</a>
<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>email</th>
        <th>Edad</th>
        <th>Acciones</th>
    </tr>

    <?php
    $resultado = $conexion->query("SELECT * FROM alumnos ORDER BY id DESC");
    if ($resultado->num_rows > 0) {
        echo "<tr><td colspan='6'>No hay alumnos registrados</td></tr>";
    }
    while ($fila = $resultado->fetch_assoc()) {
      ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['apellido']; ?></td>
            <td><?php echo $fila['email']; ?></td>
            <td><?php echo $fila['edad']; ?></td>
            
            <td>
                <a href="editar.php?id=<?php echo $fila['id']; ?>" class="boton">Editar</a>
                <a href="eliminar.php?id=<?php echo $fila['id']; ?>" class="boton">Eliminar</a>
                onclick="return confirm('¿Estás seguro de que deseas eliminar este alumno?');"
            </td>
        </tr>
   <?php } ?>
</table>
<?php include "../config/alumnos.php"; ?> 