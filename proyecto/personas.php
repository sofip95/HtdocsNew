<?php
include("conexion.php");
$con=conectar();

$sql="SELECT * FROM personas";
$query=mysqli_query($con,$sql);
?>
<?php include("includes/navegador.php")?>
<div class="container-fluid p-3 my-3">
                    <div class="row">

                    <div class="col-md-3">
                        <h4><center>Registro de Personas</center></h4>
                        <form action="insertar.php" method="POST">

                          
                            <input type="int" class="form-control mb-3" name="id" placeholder="id">
                            <input type="int" class="form-control mb-3" name="num_identificacion" placeholder="Numero de identificacion">
                            <input type="varchar" class="form-control mb-3" name="nombre" placeholder="Nombres">
                            <input type="varchar" class="form-control mb-3" name="apellido" placeholder="Apellidos">
                            <input type="varchar" class="form-control mb-3" name="edad" placeholder="Edad">
                            <input type="varchar" class="form-control mb-3" name="email" placeholder="Correo Electronico">
                            <input type="int" class="form-control mb-3" name="id_tipo" placeholder="id tipo">
                            <input type="int" class="form-control mb-3" name="id_curso" placeholder="id curso">



                            <input type="submit" class="btn btn-primary" value="Guardar">
                            <input type="reset" class="btn btn-danger" value="Limpiar">
                            
                             </form>
                            
                            


                            <p></p>
                            <h4><center>Consulta de Personas</center><h4>
                            <form action="consultar.php" method="POST">

                            <input type="int" class="form-control mb-3" name="id" placeholder="Id Persona">
                            <input type="submit" class="btn btn-primary" value="Consultar">
                             <input type="reset" class="btn btn-danger" value="Limpiar">
                             </form>
                             <p></p>
                            <h4><center>Consulta de Instructores</center><h4>
                            <form action="consultarinstru.php" method="POST">

                            <input type="int" class="form-control mb-3" name="id_tipo" placeholder="Id Tipo">
                            <input type="submit" class="btn btn-primary" value="Consultar">
                             <input type="reset" class="btn btn-danger" value="Limpiar">
                             </form>



                       
                    </div>

                    <div class="col-md-4">

                        <table class="table border : 1px solid gray;">
                            <thead thead class="table-success table-sm">
                                <tr>
                                    
                                    <th><center>Id</center></th>
                                    <th><center>Numero documento</center></th>
                                    <th><center>Nombres</center></th>
                                    <th><center>Apellidos</center></th>
                                    <th><center>Edad</center></th>
                                    <th><center>E-mail</center></th>
                                    <th><center>Id Tipo</center></th>
                                    <th><center>Id Curso</center></th>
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
                                        <td><?php echo $row['id']?></td>
                                        <td><?php echo $row['num_identificacion']?></td>
                                        <td><?php echo $row['nombre']?></td>
                                        <td><?php echo $row['apellido']?></td>
                                        <td><?php echo $row['edad']?></td>
                                        <td><?php echo $row['email']?></td>
                                        <td><?php echo $row['id_tipo']?></td>
                                        <td><?php echo $row['id_curso']?></td>
                                        
                                        <td><a href="actualizar.php?id=<?php echo $row['id'] ?>" class="btn btn-primary">Editar</a></td>
                                        <td><a href="delete.php?id=<?php echo $row['id'] ?>" class="btn btn-danger">Eliminar</a></td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                    </div>
</div>
