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

$sql="SELECT * FROM categorias WHERE id_categoria='$id'";
$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);
?>

<?php include("includes/header.php")?>
<?php include("includes/navegador.php")?>
    <body>
    
    <h2><center>Editar Informacion Categorias</center></h2>

           <div class="container mt-4">
                <form action="update_categorias.php" method="POST">

                         <input type="hidden" name="id_categoria" value=" <?php echo $row['id_categoria'] ?>">
                         <input type="text" class="form-control mb-3" name="descripcion_categoria" placeholder="Descripcion Categoria" value="<?php echo $row['descripcion_categoria']?>">
                         


                          <input type="submit" class="btn btn-primary btn-block" value="Actualizar">
                </form>

            </div>
    </body>

