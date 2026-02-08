<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$id_producto=$_POST['id_producto'];
$descripcion_producto=$_POST['descripcion_producto'];
$precio=$_POST['precio'];
$id_categoria=$_POST['id_categoria'];
$Id_proveedor=$_POST['Id_proveedor'];

if(mysqli_connect_errno())
{
    echo"<br>";
    echo"No se pudo conectar a la Base de Datos";
    exit();
}

mysqli_set_charset($con, "utf8");


$sql="INSERT INTO productos VALUES ('$id_producto','$descripcion_producto','$precio','$id_categoria','$Id_proveedor')";
$query= mysqli_query($con,$sql);

if($query){
    Header("Location: productos.php");

}else {
}
?>