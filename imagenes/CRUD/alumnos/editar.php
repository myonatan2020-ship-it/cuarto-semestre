<?php
include "../config/conexion.php";
include "../includes/funciones.php";
include "../includes/header.php";

if(!isset($_GET['id']))
{
    ir("index.php");
}
$id = (int)$_GET['id'];
$resultado = $conexion->query("SELECT * FROM alumnos WHERE id = $id"); 
if($resultado->num_rows == 0)
{
    ir("index.php");
}
$alumno = $resultado->fetch_assoc();
$errores = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST')
    
    {
        $nombre = limpiar($_POST['nombre']);
        $apellido = limpiar($_POST['apellido']);
        $email = limpiar($_POST['email']);
        $edad = limpiar($_POST['edad']);

        if($nombre == ""){
            $errores[] = "falta el nombre";}
        if($apellido == ""){
            $errores[] = "falta el apellido";}
        if($email == ""){
            $errores[] = "falta el email";}
        if($edad == ""|| $edad < 0){  
            $errores[] = "falta la edad";}

        if(count($errores) == 0)
        {
            $sql = "UPDATE alumnos SET nombre='$nombre', apellido='$apellido', email='$email', edad='$edad' WHERE id=$id";
            if($conexion->query($sql)){
                ir("index.php");
            }else{
                $errores[] = "no se pudo actualizar el registro: " . $conexion->error;
            }
            
        }
            

    }
?>

<h2>Editar Alumno</h2>

<?php
if(count($errores) > 0){
    echo "<ul>";
    foreach($errores as $error){
        echo "<li>$error</li>";
    }
    echo "</ul>";
}
?>

<form action="editar.php?id=<?php echo $id; ?>" method="POST">
    <label for="nombre">Nombre:
    <input type="text" name="nombre" id="nombre" value="<?php echo $alumno['nombre']; ?>">
    
    <label for="apellido">Apellido:
    <input type="text" name="apellido" id="apellido" value="<?php echo $alumno['apellido']; ?>">
    
    <label for="email">Email:
    <input type="email" name="email" id="email" value="<?php echo $alumno['email']; ?>">
    
    <label for="edad">Edad:
    <input type="number" name="edad" id="edad" value="<?php echo $alumno['edad']; ?>">
    </label>

    <button type="submit">Actualizar Alumno</button>
    