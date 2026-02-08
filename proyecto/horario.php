<?php
include("conexion.php");
$con=conectar();

$sql="SELECT * FROM horario";
$query=mysqli_query($con,$sql);
?>
<?php include("includes/navegador.php")?>
<div class="container-fluid p-3 my-3">
                    <div class="row">

                    <div class="col-md-3">
                        <h4><center>Registro de Horario</center></h4>
                        <form action="insertarhorario.php" method="POST">

                            <input type="int" class="form-control mb-3" name="id_horario" placeholder="Id Horario">
                            <input type="varchar" class="form-control mb-3" name="dia" placeholder="Dia">
                            <input type="time" class="form-control mb-3" name="hora" placeholder="Hora">

                            <input type="submit" class="btn btn-primary" value="Guardar">
                            <input type="reset" class="btn btn-danger" value="Limpiar">
                            
                             </form>
                            
                            


                        


                       
                    </div>

                    <div class="col-md-4">

                        <table class="table border : 1px solid gray;">
                            <thead thead class="table-success table-sm">
                                <tr>
                                    <th><center>Id Horario</center></th>
                                    <th><center>Dia</center></th>
                                    <th><center>Hora</center></th>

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
                                        <td><?php echo $row['id_horario']?></td>
                                        <td><?php echo $row['dia']?></td>
                                        <td><?php echo $row['hora']?></td>
                                        
                                        <td><a href="actualizarhorario.php?id=<?php echo $row['id_horario'] ?>" class="btn btn-primary">Editar</a></td>
                                        <td><a href="deletehorario.php?id=<?php echo $row['id_horario'] ?>" class="btn btn-danger">Eliminar</a></td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                    </div>
</div>
