<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$id_categoria=$_POST['id_categoria'];
$descripcion_categoria=$_POST['descripcion_categoria'];

if(mysqli_connect_errno())
{
    echo"<br>";
    echo"No se pudo conectar a la Base de Datos";
    exit();
}

mysqli_set_charset($con, "utf8");


$sql="INSERT INTO categorias VALUES ('$id_categoria','$descripcion_categoria')";
$query= mysqli_query($con,$sql);

if($query){
    Header("Location: categorias.php");

}else {
}
?>