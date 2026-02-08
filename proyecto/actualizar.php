<!--Actualizar la base de datos-->

<?php 
    include("conexion.php");
    $con=conectar();

$id=$_GET['id'];

if (mysqli_connect_errno()) {
    echo "<br>";
    echo "No pudo conectarse con la base de datos";
    exit();
}
mysqli_set_charset($con, "utf8");

$sql="SELECT * FROM personas WHERE id='$id'";
$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);

?>
<?php include("includes/navegador.php")?>
    <body>
    
    <h2><center>Editar Informacion Personas</center></h2>

           <div class="container mt-4">
                <form action="update.php" method="POST">

                         <input type="hidden" name="id" value=" <?php echo $row['id'] ?>">
                         <input type="int" class="form-control mb-3" name="num_identificacion" placeholder="Numero Identificacion" value="<?php echo $row['num_identificacion']?>">
                         <input type="varchar" class="form-control mb-3" name="nombre" placeholder="Nombre" value="<?php echo $row['nombre']?>">
                         <input type="varchar" class="form-control mb-3" name="apellido" placeholder="Apellido" value="<?php echo $row['apellido']?>">
                         <input type="int" class="form-control mb-3" name="edad" placeholder="edad" value="<?php echo $row['edad']?>">
                         <input type="varchar" class="form-control mb-3" name="email" placeholder="Correo Electronico" value="<?php echo $row['email']?>">
                         <input type="int" class="form-control mb-3" name="id_tipo" placeholder="id_tipo" value="<?php echo $row['id_tipo']?>">
                         <input type="int" class="form-control mb-3" name="id_curso" placeholder="id_curso" value="<?php echo $row['id_curso']?>">


                          <input type="submit" class="btn btn-primary btn-block" value="Actualizar">
                </form>

            </div>
    </body>

