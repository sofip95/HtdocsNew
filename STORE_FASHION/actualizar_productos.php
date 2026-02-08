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

$sql="SELECT * FROM productos WHERE id_producto='$id'";
$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);
?>

<?php include("includes/header.php")?>
<?php include("includes/navegador.php")?>
    <body>
    
    <h2><center>Editar Informacion Productos</center></h2>

           <div class="container mt-4">
                <form action="update_producto.php" method="POST">

                         <input type="hidden" name="id_producto" value=" <?php echo $row['id_producto'] ?>">
                         
                         <input type="text" class="form-control mb-3" name="descripcion_producto" placeholder="Descripcion_Producto" value="<?php echo $row['descripcion_producto']?>">
                         <input type="text" class="form-control mb-3" name="precio" placeholder="Precio" value="<?php echo $row['precio']?>">
                         <input type="text" class="form-control mb-3" name="id_categoria" placeholder="Id Categoria" value="<?php echo $row['id_categoria']?>">
                         <input type="text" class="form-control mb-3" name="Id_proveedor" placeholder="Id Proveedor" value="<?php echo $row['Id_proveedor']?>">
                         


                          <input type="submit" class="btn btn-primary btn-block" value="Actualizar">
                </form>

            </div>
    </body>