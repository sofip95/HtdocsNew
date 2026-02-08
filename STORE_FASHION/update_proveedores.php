<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$tipo_documento=$_POST['tipo_documento'];
$id_proveedor=$_POST['id_proveedor'];
$nombres=$_POST['nombres'];
$apellidos=$_POST['apellidos'];
$direccion=$_POST['direccion'];
$celular=$_POST['celular'];
$email=$_POST['email'];

if(mysqli_connect_errno())
{
    echo"<br>";
    echo"No se pudo conectar a la Base de Datos";
    exit();
}

mysqli_set_charset($con, "utf8");

$sql="UPDATE proveedores SET tipo_documento='$tipo_documento',nombres='$nombres',apellidos='$apellidos', 
direccion='$direccion',celular='$celular',email='$email' WHERE id_proveedor='$id_proveedor'";
$query=mysqli_query($con,$sql);

if($query){
    Header("Location: proveedor.php");
}
?>