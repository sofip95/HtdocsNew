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

    $sql="SELECT * FROM productos";
    $query=mysqli_query($con,$sql);
?>
<?php include("includes/header.php") ?>
<?php include("includes/navegador.php") ?>
<div class="container-fluid p-3 my-3">
        <div class="row">

            <div class= "col-md-3">
                <h4><center>Registro de Productos</center></h4>
                    <form action="insertar_productos.php" method="post">
                 
                         <input type="text" class="form-control mb-3" name="id_producto" placeholder="Id Producto">
                         <input type="text" class="form-control mb-3" name="descripcion_producto" placeholder="Descripcion Producto">
                         <input type="text" class="form-control mb-3" name="precio" placeholder="Precio">
                         <input type="text" class="form-control mb-3" name="id_categoria" placeholder="Id Categoria">
                         <input type="text" class="form-control mb-3" name="Id_proveedor" placeholder="Id Proveedor">
                         


                         <input type="submit" class="btn btn-primary" value="Guardar">
                         <input type="reset" class="btn btn-primary" value="Limpiar">
                    
                    </form>
            </div>

            <div class="col-md-4">

            <table class="table border : 1px solid gray;">
                <thead thead class= "table-success table-sm">
                    <tr>
                        <th><center>Id Producto</center></th>
                        <th><center>Descripcion Producto</center></th>
                        <th><center>Precio</center></th>
                        <th><center>Id Categoria</center></th>
                        <th><center>Id Proveedor</center></th>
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
                            <td><?php echo $row['id_producto']?></td>
                            <td><?php echo $row['descripcion_producto']?></td>
                            <td><?php echo $row['precio']?></td>
                            <td><?php echo $row['id_categoria']?></td>
                            <td><?php echo $row['id_proveedor']?></td>


                            <td><a href="actualizar_productos.php?id=<?php echo $row['id_producto']?>" class="btn btn-primary">Editar</a></td>
                            <td><a href="delete_productos.php?id=<?php echo $row['id_producto']?>" class="btn btn-danger">Eliminar</a></td>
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