<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$id_factura=$_POST['id_factura'];
$fecha_factura=$_POST['fecha_factura'];
$id_cliente=$_POST['id_cliente'];

if(mysqli_connect_errno())
{
    echo"<br>";
    echo"No se pudo conectar a la Base de Datos";
    exit();
}

mysqli_set_charset($con, "utf8");

$sql="UPDATE facturas SET fecha_factura='$fecha_factura',id_cliente='$id_cliente' WHERE id_factura='$id_factura'";
$query=mysqli_query($con,$sql);

if($query){
    Header("Location: facturas.php");
}
?>