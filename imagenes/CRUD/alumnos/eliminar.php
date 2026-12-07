<?php
include "../config/conexion.php";
include "../includes/funciones.php";

if(isset($_GET["id"])){
    $id = (int)$_GET["id"];
    $conexion->query("DELETE FROM alumnos WHERE id = $id");
}

header("Location: index.php");
exit;
?>