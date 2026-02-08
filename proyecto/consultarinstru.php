<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>consulta Instructores</title>
</head>
<body>
    <?php include("includes/navegador.php")?>
    <?php
     include("conexion.php");
     $con=conectar(); 
     
     $id_tipo=$_POST['id_tipo'];
     
     if(mysqli_connect_errno())
     {
        echo "<br>";
        echo "No pudo conectarse a la Base de Datos";
        exit();
    }
        $consulta="SELECT  id,num_identificacion, nombre, apellido, edad,email, id_tipo,id_curso FROM personas where id_tipo='$id_tipo'";
        $resultados=mysqli_query($con, $consulta);
        mysqli_set_charset($con, "utf8");
        echo '<div class="container-fluid p-3 my-3">';
        echo '<div class="col-md-4">';
        echo '<table class="table border : 1px solid gray;">';
                                      echo '<thead thead class="table-success table-sm">
                                      <tr>
                                      <th><center>Id</center> </th>
                                         <th><center>Numero Identificacion</center> </th>
                                         <th><center>Nombres</center> </th>
                                         <th><center>Apellidos</center> </th>
                                         <th><center>Edad</center> </th>
                                         <th><center>E-mail</center> </th>
                                         <th><center>Id Tipo</center> </th>
                                         <th><center>Id Curso</center> </th>
                                         <th></th>
                                         <th></th>
                                         <th></th>
                                         <th></th>
                                         </tr>
                                      </thead>
                                      <tbody>';   
                                            
                                      while($row=mysqli_fetch_array($resultados)){

                                        echo"<tr>";
                                            
                                            echo"<td>"; echo $row['id']; echo"</td>";
                                            echo"<td>"; echo $row['num_identificacion']; echo"</td>";
                                            echo"<td>"; echo $row['nombre']; echo"</td>";
                                            echo"<td>"; echo $row['apellido']; echo"</td>";
                                            echo"<td>"; echo $row['edad']; echo"</td>";
                                            echo"<td>"; echo $row['email']; echo"</td>";
                                            echo"<td>"; echo $row['id_tipo']; echo"</td>";
                                            echo"<td>"; echo $row['id_curso']; echo"</td>";

                                            echo"</tr>";

                                      }

                                      echo "</tbody>
                                      </table>";
                                      echo "<div>";
                                      echo "<div>";
?>




</body>
</html>