<?php
include("conexion.php");
$con=conectar();

$sql="SELECT * FROM cursos";
$query=mysqli_query($con,$sql);
?>
<?php include("includes/navegador.php")?>
<div class="container-fluid p-3 my-3">
                    <div class="row">

                    <div class="col-md-3">
                        <h4><center>Registro de Cursos</center></h4>
                        <form action="insertarcursos.php" method="POST">

                            <input type="int" class="form-control mb-3" name="id_curso" placeholder="Id Curso">
                            <input type="varchar" class="form-control mb-3" name="nombre" placeholder="Nombre">
                            <input type="int" class="form-control mb-3" name="id_horario" placeholder="Id Horario">
                            <input type="int" class="form-control mb-3" name="instru_asignado" placeholder="Instructor asignado">

                            <input type="submit" class="btn btn-primary" value="Guardar">
                            <input type="reset" class="btn btn-danger" value="Limpiar">
                            
                             </form>
                            
                            


                            <p></p>
                            <h4><center>Consulta de Cursos</center><h4>
                            <form action="consultarcursos.php" method="POST">

                            <input type="int" class="form-control mb-3" name="id_curso" placeholder="Id Curso">
                            <input type="submit" class="btn btn-primary" value="Consultar">
                             <input type="reset" class="btn btn-danger" value="Limpiar">
                             </form>


                       
                    </div>

                    <div class="col-md-4">

                        <table class="table border : 1px solid gray;">
                            <thead thead class="table-success table-sm">
                                <tr>
                                    <th><center>Id Curso</center></th>
                                    <th><center>Nombre</center></th>
                                    <th><center>Id Horario</center></th>
                                    <th><center>Intructor Asignado</center></th>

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
                                        <td><?php echo $row['id_curso']?></td>
                                        <td><?php echo $row['nombre']?></td>
                                        <td><?php echo $row['id_horario']?></td>
                                        <td><?php echo $row['instru_asignado']?></td>
                                        
                                        <td><a href="actualizarcursos.php?id=<?php echo $row['id_curso'] ?>" class="btn btn-primary">Editar</a></td>
                                        <td><a href="deletecursos.php?id=<?php echo $row['id_curso'] ?>" class="btn btn-danger">Eliminar</a></td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                    </div>
</div>
