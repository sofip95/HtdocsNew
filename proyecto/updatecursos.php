<!-- Insertar datos en la base de datos-->
<?php
include("conexion.php");
$con=conectar();

$id_curso=$_POST['id_curso'];
$nombre=$_POST['nombre'];
$id_horario=$_POST['id_horario'];
$instru_asignado=$_POST['instru_asignado'];


if (mysqli_connect_errno()) {
    echo "<br>";
    echo "No pudo conectarse con la base de datos";
    exit();
}
mysqli_set_charset($con, "utf8");

$sql="UPDATE cursos SET nombre='$nombre',id_horario='$id_horario',instru_asignado='$instru_asignado' WHERE id_curso='$id_curso'";
$query=mysqli_query($con,$sql);


if($query){
    Header("Location: cursos.php");
}
?>