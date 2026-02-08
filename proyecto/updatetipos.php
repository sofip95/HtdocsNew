<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$id_tipo=$_POST['id_tipo'];
$descripcion=$_POST['descripcion'];


if (mysqli_connect_errno()) {
    echo "<br>";
    echo "No pudo conectarse con la base de datos";
    exit();
}
mysqli_set_charset($con, "utf8");

$sql="UPDATE tipos SET descripcion='$descripcion'WHERE id_tipo='$id_tipo'";
$query=mysqli_query($con,$sql);


if($query){
    Header("Location: tipos.php");
}
?>