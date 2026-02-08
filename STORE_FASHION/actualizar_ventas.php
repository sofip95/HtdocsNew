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

$sql="SELECT * FROM ventas WHERE id_venta='$id'";
$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);
?>

<?php include("includes/header.php")?>
<?php include("includes/navegador.php")?>
    <body>
    
    <h2><center>Editar Informacion Venta</center></h2>

           <div class="container mt-4">
                <form action="update_ventas.php" method="POST">

                         <input type="hidden" name="id_venta" value=" <?php echo $row['id_venta'] ?>">
                         
                         <input type="text" class="form-control mb-3" name="id_factura" placeholder="id factura" value="<?php echo $row['id_factura']?>">
                         <input type="text" class="form-control mb-3" name="id_producto" placeholder="id producto" value="<?php echo $row['id_producto']?>">
                         <input type="text" class="form-control mb-3" name="cantidad" placeholder="cantidad" value="<?php echo $row['cantidad']?>">
                         



                          <input type="submit" class="btn btn-primary btn-block" value="Actualizar">
                </form>

            </div>
    </body>

