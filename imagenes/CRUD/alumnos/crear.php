<?php
include "../config/conexion.php";
include "../includes/funciones.php";
include "../includes/header.php";

$errores = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $nombre = limpiar($_POST['nombre']);
        $apellido = limpiar($_POST['apellido']);
        $email = limpiar($_POST['email']);
        $edad = limpiar($_POST['edad']);

        if($nombre == ""){$errores[] = "falta el nombre";}
        if($apellido == ""){$errores[] = "falta el apellido";}
        if($email == ""){$errores[] = "falta el email";}
        if($edad == ""){$errores[] = "falta la edad";}

        if(count($errores) == 0)
        {
            $sql = "INSERT INTO alumnos (nombre, apellido, email, edad)
             VALUES ('$nombre', '$apellido', '$email', '$edad')";
            if($conexion->query($sql)){
                ir("index.php");
            }else{
                $errores[] = "Error al insertar el alumno: " . $conexion->error;
            }
            
        }
            echo "<ul>";
            foreach($errores as $error){
                echo "<li>$error</li>";
            }
            echo "</ul>";

    }


?>
<form action="crear.php" method="POST">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" required>
    <br>
    <label for="apellido">Apellido:</label>
    <input type="text" name="apellido" id="apellido" required>
    <br>
    <label for="email">Email:</label>
    <input type="email" name="email" id="email" required>
    <br>
    <label for="edad">Edad:</label>
    <input type="number" name="edad" id="edad" required>
    <br>
    <input type="submit" value="Crear Alumno">
    </form>
    <?php include "../includes/footer.php"; ?>
