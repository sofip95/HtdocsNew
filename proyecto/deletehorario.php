<!--Eliminar en la base de datos-->
<?php

include("conexion.php");
$con=conectar();

$id_horario=$_GET['id'];

if (mysqli_connect_errno()) {
    echo "<br>";
    echo "No pudo conectarse con la base de datos";
    exit();
}
mysqli_set_charset($con, "utf8");

$sql="DELETE FROM horario WHERE id_horario='$id_horario'";
$query=mysqli_query($con,$sql);


if($query){
    Header("Location: horario.php");
}
?>