<!--Actualizar la base de datos-->

<?php 
    include("conexion.php");
    $con=conectar();

$id=$_GET['id'];

if(mysqli_connect_errno())
{
    echo"<br>";
    echo"No se pudo conectar a la Base de Datos";
    exit();
}

mysqli_set_charset($con, "utf8");

$sql="SELECT * FROM clientes WHERE id_cliente='$id'";
$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);
?>

<?php include("includes/header.php")?>
<?php include("includes/navegador.php")?>
    <body>
    
    <h2><center>Editar Informacion Cliente</center></h2>

           <div class="container mt-4">
                <form action="update.php" method="POST">

                         <input type="hidden" name="id_cliente" value=" <?php echo $row['id_cliente'] ?>">
                         
                         <input type="text" class="form-control mb-3" name="tipo_documento" placeholder="tipo_documento" value="<?php echo $row['tipo_documento']?>">
                         <input type="text" class="form-control mb-3" name="nombres" placeholder="Nombres" value="<?php echo $row['nombres']?>">
                         <input type="text" class="form-control mb-3" name="apellidos" placeholder="Apellidos" value="<?php echo $row['apellidos']?>">
                         <input type="text" class="form-control mb-3" name="direccion" placeholder="Direccion" value="<?php echo $row['direccion']?>">
                         <input type="text" class="form-control mb-3" name="celular" placeholder="Celular" value="<?php echo $row['celular']?>">
                         <input type="text" class="form-control mb-3" name="email" placeholder="Correo Electronico" value="<?php echo $row['email']?>">
                         <input type="text" class="form-control mb-3" name="fecha_nacimiento" placeholder="Fecha_nacimiento" value="<?php echo $row['fecha_nacimiento']?>">


                          <input type="submit" class="btn btn-primary btn-block" value="Actualizar">
                </form>

            </div>
    </body>

