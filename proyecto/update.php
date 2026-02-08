<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$id=$_POST['id'];
$nombre=$_POST['nombre'];
$apellido=$_POST['apellido'];
$edad=$_POST['edad'];
$email=$_POST['email'];
$id_tipo=$_POST['id_tipo'];
$id_curso=$_POST['id_curso'];


if (mysqli_connect_errno()) {
    echo "<br>";
    echo "No pudo conectarse con la base de datos";
    exit();
}
mysqli_set_charset($con, "utf8");

$sql="UPDATE personas SET nombre='$nombre',apellido='$apellido',edad='$edad',email='$email',id_tipo='$id_tipo',id_curso='$id_curso' WHERE id='$id'";
$query=mysqli_query($con,$sql);


if($query){
    Header("Location: personas.php");
}
?>