<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$id_producto=$_POST['Id_producto'];
$descripcion_producto=$_POST['descripcion_producto'];
$precio=$_POST['precio'];
$id_categoria=$_POST['id_categoria'];
$Id_proveedor=$_POST['id_proveedor'];

if(mysqli_connect_errno())
{
    echo"<br>";
    echo"No se pudo conectar a la Base de Datos";
    exit();
}

mysqli_set_charset($con, "utf8");

$sql="UPDATE productos SET descripcion_producto='$descripcion_producto',precio='$precio',id_categoria='$id_categoria', 
Id_proveedor='$id_proveedor' WHERE Id_producto='$Id_producto'";
$query=mysqli_query($con,$sql);

if($query){
    Header("Location: productos.php");
}
?>