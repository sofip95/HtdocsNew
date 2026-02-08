<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$id_venta=$_POST['id_venta'];
$id_factura=$_POST['id_factura'];
$id_producto=$_POST['id_producto'];
$cantidad=$_POST['cantidad'];

if(mysqli_connect_errno())
{
    echo"<br>";
    echo"No se pudo conectar a la Base de Datos";
    exit();
}

mysqli_set_charset($con, "utf8");



$sql="INSERT INTO ventas VALUES ('$id_venta','$id_factura','$id_producto','$cantidad')";
$query= mysqli_query($con,$sql);

if($query){
    Header("Location: ventas.php");

}else {
}
?>