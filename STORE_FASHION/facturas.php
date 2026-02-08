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

    $sql="SELECT * FROM facturas";
    $query=mysqli_query($con,$sql);
?>
<?php include("includes/header.php") ?>
<?php include("includes/navegador.php") ?>
<div class="container-fluid p-3 my-3">
        <div class="row">

            <div class= "col-md-3">
                <h4><center>Registro de Facturas</center></h4>
                    <form action="insertar_facturas.php" method="post">
                 
                         
                         <input type="text" class="form-control mb-3" name="id_factura" placeholder="Id Factura">
                         <input type="date" class="form-control mb-3" name="fecha_factura" placeholder="">
                         <input type="text" class="form-control mb-3" name="id_cliente" placeholder="Id Cliente">



                         <input type="submit" class="btn btn-primary" value="Guardar">
                         <input type="reset" class="btn btn-primary" value="Limpiar">
                    
                    </form>
            </div>

            <div class="col-md-4">

            <table class="table border : 1px solid gray;">
                <thead thead class= "table-success table-sm">
                    <tr>
                        <th><center>Id Factura</center></th>
                        <th><center>Fecha Factura</center></th>
                        <th><center>Id Cliente</center></th>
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
                            <td><?php echo $row['id_factura']?></td>
                            <td><?php echo $row['fecha_factura']?></td>
                            <td><?php echo $row['id_cliente']?></td>

                            <td><a href="actualizar_facturas.php?id=<?php echo $row['id_factura']?>" class="btn btn-primary">Editar</a></td>
                            <td><a href="delete_facturas.php?id=<?php echo $row['id_factura']?>" class="btn btn-danger">Eliminar</a></td>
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