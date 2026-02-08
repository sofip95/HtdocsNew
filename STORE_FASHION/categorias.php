<?php
    include("conexion.php");
    $con=conectar();

    if(mysqli_connect_errno())
{
    echo"<br>";
    echo"No se pudo conectar a la Base de Datos";
    exit();
}

mysqli_set_charset($con, "utf8");

    $sql="SELECT * FROM categorias";
    $query=mysqli_query($con,$sql);
?>
<?php include("includes/header.php") ?>
<?php include("includes/navegador.php") ?>
<div class="container-fluid p-3 my-3">
        <div class="row">

            <div class= "col-md-3">
                <h4><center>Registro de Categorias</center></h4>
                    <form action="insertar_categorias.php" method="post">
                 
                         <input type="text" class="form-control mb-3" name="id_categoria" placeholder="id categoria">
                         <input type="text" class="form-control mb-3" name="descripcion_categoria" placeholder="descripcion categoria">
                         


                         <input type="submit" class="btn btn-primary" value="Guardar">
                         <input type="reset" class="btn btn-primary" value="Limpiar">
                    
                    </form>
            </div>

            <div class="col-md-4">

            <table class="table border : 1px solid gray;">
                <thead thead class= "table-success table-sm">
                    <tr>
                        <th><center>Id Categoria</center></th>
                        <th><center>Descripcion Categoria</center></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>                
                </thead>


                <tbody>
                    <?php
                        while($row=mysqli_fetch_array($query)){
                    ?>
                        <tr>
                            <td><?php echo $row['id_categoria']?></td>
                            <td><?php echo $row['descripcion_categoria']?></td>


                            <td><a href="actualizar_categorias.php?id=<?php echo $row['id_categoria']?>" class="btn btn-primary">Editar</a></td>
                            <td><a href="delete_categorias.php?id=<?php echo $row['id_categoria']?>" class="btn btn-danger">Eliminar</a></td>
                        </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

    
</body>
<?php include("includes/footer.php")?>