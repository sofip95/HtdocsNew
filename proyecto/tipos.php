<?php
include("conexion.php");
$con=conectar();

$sql="SELECT * FROM tipos";
$query=mysqli_query($con,$sql);
?>
<?php include("includes/navegador.php")?>
<div class="container-fluid p-3 my-3">
                    <div class="row">

                    <div class="col-md-3">
                        <h4><center>Registro de Tipos</center></h4>
                        <form action="insertartipos.php" method="POST">

                            <input type="int" class="form-control mb-3" name="id_tipo" placeholder="Id Tipo">
                            <input type="varchar" class="form-control mb-3" name="descripcion" placeholder="Descripcion">

                            <input type="submit" class="btn btn-primary" value="Guardar">
                            <input type="reset" class="btn btn-danger" value="Limpiar">
                            
                             </form>
                            
                            




                       
                    </div>

                    <div class="col-md-4">

                        <table class="table border : 1px solid gray;">
                            <thead thead class="table-success table-sm">
                                <tr>
                                    <th><center>Id Tipo</center></th>
                                    <th><center>Descripcion</center></th>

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
                                        <td><?php echo $row['id_tipo']?></td>
                                        <td><?php echo $row['descripcion']?></td>
                                        
                                        <td><a href="actualizartipos.php?id=<?php echo $row['id_tipo'] ?>" class="btn btn-primary">Editar</a></td>
                                        <td><a href="deletetipos.php?id=<?php echo $row['id_tipo'] ?>" class="btn btn-danger">Eliminar</a></td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                    </div>
</div>
