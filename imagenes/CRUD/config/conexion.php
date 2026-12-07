<?php
$host = "localhost";
$usuario = "root";
$clave = "";
$base = "escuela";

$conexion = new mysqli($host, $usuario, $clave, $base);

if($conexion->connect_error){
    die("no se pudo conectar: " . $conexion->connect_error);
}
$conexion->set_charset("utf8");
?>