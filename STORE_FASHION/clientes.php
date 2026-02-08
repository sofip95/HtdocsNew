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

    $sql="SELECT * FROM clientes";
    $query=mysqli_query($con,$sql);
?>
<?php include("includes/header.php") ?>
<?php include("includes/navegador.php") ?>
<div class="container-fluid p-3 my-3">
        <div class="row">

            <div class= "col-md-3">
                <h4><center>Registro de Clientes</center></h4>
                    <form action="insertar.php" method="post">
                 
                         <input type="text" class="form-control mb-3" name="tipo_documento" placeholder="Tipo Documento">
                         <input type="text" class="form-control mb-3" name="id_clientes" placeholder="Id Cliente">
                         <input type="text" class="form-control mb-3" name="nombres" placeholder="Nombres">
                         <input type="text" class="form-control mb-3" name="apellidos" placeholder="Apellidos">
                         <input type="text" class="form-control mb-3" name="direccion" placeholder="Direccion">
                         <input type="text" class="form-control mb-3" name="celular" placeholder="Celular">
                         <input type="text" class="form-control mb-3" name="email" placeholder="Correo Electronico">
                         <p1>Fecha Nacimiento</p1>
                         <input type="date" class="form-control mb-3" name="fecha_nacimiento" placeholder="">



                         <input type="submit" class="btn btn-primary" value="Guardar">
                         <input type="reset" class="btn btn-primary" value="Limpiar">
                    
                    </form>
            </div>

            <div class="col-md-4">

            <table class="table border : 1px solid gray;">
                <thead thead class= "table-success table-sm">
                    <tr>
                        <th><center>Tipo Documento</center></th>
                        <th><center>Numero documento</center></th>
                        <th><center>Nombres</center></th>
                        <th><center>Apellidos</center></th>
                        <th><center>Direccion</center></th>
                        <th><center>Celular</center></th>
                        <th><center>E-mail</center></th>
                        <th><center>Fecha nacimiento</center></th>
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
                            <td><?php echo $row['tipo_documento']?></td>
                            <td><?php echo $row['id_cliente']?></td>
                            <td><?php echo $row['nombres']?></td>
                            <td><?php echo $row['apellidos']?></td>
                            <td><?php echo $row['direccion']?></td>
                            <td><?php echo $row['celular']?></td>
                            <td><?php echo $row['email']?></td>
                            <td><?php echo $row['fecha_nacimiento']?></td>

                            <td><a href="actualizar.php?id=<?php echo $row['id_cliente']?>" class="btn btn-primary">Editar</a></td>
                            <td><a href="delete.php?id=<?php echo $row['id_cliente']?>" class="btn btn-danger">Eliminar</a></td>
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
	