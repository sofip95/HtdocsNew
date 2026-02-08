<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$tipo_documento=$_POST['tipo_documento'];
$id_cliente=$_POST['id_clientes'];
$nombres=$_POST['nombres'];
$apellidos=$_POST['apellidos'];
$direccion=$_POST['direccion'];
$celular=$_POST['celular'];
$email=$_POST['email'];
$fecha_nacimiento=$_POST['fecha_nacimiento'];

if(mysqli_connect_errno())
{
    echo"<br>";
    echo"No se pudo conectar a la Base de Datos";
    exit();
}

mysqli_set_charset($con, "utf8");

$sql="INSERT INTO clientes VALUES ('$tipo_documento','$id_cliente','$nombres','$apellidos','$direccion','$celular','$email','$fecha_nacimiento')";
$query= mysqli_query($con,$sql);

if($query){
    Header("Location: clientes.php");

}else {
}
?>