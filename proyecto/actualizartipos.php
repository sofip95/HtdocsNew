<!--Actualizar la base de datos-->

<?php 
    include("conexion.php");
    $con=conectar();

$id_tipo=$_GET['id'];

if (mysqli_connect_errno()) {
    echo "<br>";
    echo "No pudo conectarse con la base de datos";
    exit();
}
mysqli_set_charset($con, "utf8");

$sql="SELECT * FROM tipos WHERE id_tipo='$id_tipo'";
$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);

?>
<?php include("includes/navegador.php")?>
    <body>
    
    <h2><center>Editar Informacion Tipos</center></h2>

           <div class="container mt-4">
                <form action="updatetipos.php" method="POST">

                         <input type="hidden" name="id_tipo" value=" <?php echo $row['id_tipo'] ?>">
                         
                         <input type="varchar" class="form-control mb-3" name="descripcion" placeholder="Descripcion" value="<?php echo $row['descripcion']?>">


                          <input type="submit" class="btn btn-primary btn-block" value="Actualizar">
                </form>

            </div>
    </body>

