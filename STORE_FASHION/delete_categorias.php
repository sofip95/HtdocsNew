<!--Eliminar en la base de datos-->
<?php

include("conexion.php");
$con=conectar();

$id_categoria=$_GET['id'];

if(mysqli_connect_errno())
{
    echo"<br>";
    echo"No se pudo conectar a la Base de Datos";
    exit();
}

mysqli_set_charset($con, "utf8");

$sql="DELETE FROM categorias WHERE id_categoria='$id_categoria'";
$query=mysqli_query($con,$sql);

if($query){
    Header("Location: categorias.php");
}
?>