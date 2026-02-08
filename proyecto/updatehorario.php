<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$id_horario=$_POST['id_horario'];
$dia=$_POST['dia'];
$hora=$_POST['hora'];


if (mysqli_connect_errno()) {
    echo "<br>";
    echo "No pudo conectarse con la base de datos";
    exit();
}
mysqli_set_charset($con, "utf8");

$sql="UPDATE horario SET dia='$dia',hora='$hora'WHERE id_horario='$id_horario'";
$query=mysqli_query($con,$sql);


if($query){
    Header("Location: horario.php");
}
?>