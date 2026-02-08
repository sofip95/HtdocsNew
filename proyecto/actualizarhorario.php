<!--Actualizar la base de datos-->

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

$sql="SELECT * FROM horario WHERE id_horario='$id_horario'";
$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);

?>
<?php include("includes/navegador.php")?>
    <body>
    
    <h2><center>Editar Informacion Horarios</center></h2>

           <div class="container mt-4">
                <form action="updatehorario.php" method="POST">

                         <input type="hidden" name="id_horario" value=" <?php echo $row['id_horario'] ?>">
                         
                         <input type="varchar" class="form-control mb-3" name="dia" placeholder="dia" value="<?php echo $row['dia']?>">
                         <input type="int" class="form-control mb-3" name="hora" placeholder="hora" value="<?php echo $row['hora']?>">


                          <input type="submit" class="btn btn-primary btn-block" value="Actualizar">
                </form>

            </div>
    </body>

