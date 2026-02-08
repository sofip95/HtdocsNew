<!--Actualizar la base de datos-->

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

$sql="SELECT * FROM cursos WHERE id_curso='$id_curso'";
$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);

?>
<?php include("includes/navegador.php")?>
    <body>
    
    <h2><center>Editar Informacion Cursos</center></h2>

           <div class="container mt-4">
                <form action="updatecursos.php" method="POST">

                         <input type="hidden" name="id_curso" value=" <?php echo $row['id_curso'] ?>">
                         
                         <input type="varchar" class="form-control mb-3" name="nombre" placeholder="Nombre" value="<?php echo $row['nombre']?>">
                         <input type="int" class="form-control mb-3" name="id_horario" placeholder="id_horario" value="<?php echo $row['id_horario']?>">
                         <input type="int" class="form-control mb-3" name="instru_asignado" placeholder="instru_asignado" value="<?php echo $row['instru_asignado']?>">


                          <input type="submit" class="btn btn-primary btn-block" value="Actualizar">
                </form>

            </div>
    </body>

