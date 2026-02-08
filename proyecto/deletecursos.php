<!--Eliminar en la base de datos-->
<?php

include("conexion.php");
$con=conectar();

$id_curso=$_GET['id'];

if (mysqli_connect_errno()) {
    echo "<br>";
    echo "No pudo conectarse con la base de datos";
    exit();
}
mysqli_set_charset($con, "utf8");

$sql="DELETE FROM cursos WHERE id_curso='$id_curso'";
$query=mysqli_query($con,$sql);


if($query){
    Header("Location: cursos.php");
}
?>