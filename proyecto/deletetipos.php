<!--Eliminar en la base de datos-->
<?php

include("conexion.php");
$con=conectar();

$id_tipo=$_GET['id'];

if (mysqli_connect_errno()) {
    echo "<br>";
    echo "No pudo conectarse con la base de datos";
    exit();
}
mysqli_set_charset($con, "utf8");

$sql="DELETE FROM tipos WHERE id_tipo='$id_tipo'";
$query=mysqli_query($con,$sql);


if($query){
    Header("Location:tipos.php");
}
?>