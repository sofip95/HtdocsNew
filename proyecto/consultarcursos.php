<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>consulta Cursos</title>
</head>
<body>
    <?php include("includes/navegador.php")?>
    <?php
     include("conexion.php");
     $con=conectar(); 
     
     $id_curso=$_POST['id_curso'];
     
     if(mysqli_connect_errno())
     {
        echo "<br>";
        echo "No pudo conectarse a la Base de Datos";
        exit();
    }
        $consulta="SELECT  id_curso,nombre, id_horario, instru_asignado FROM cursos where id_curso='$id_curso'";
        $resultados=mysqli_query($con, $consulta);
        mysqli_set_charset($con, "utf8");
        echo '<div class="container-fluid p-3 my-3">';
        echo '<div class="col-md-4">';
        echo '<table class="table border : 1px solid gray;">';
                                      echo '<thead thead class="table-success table-sm">
                                      <tr>
                                         <th><center>Nombre</center> </th>
                                         <th><center>Id Horario</center> </th>
                                         <th><center>Instructor Asignado</center> </th>
                                         <th></th>
                                         <th></th>
                                         <th></th>
                                         <th></th>
                                         </tr>
                                      </thead>
                                      <tbody>';   
                                            
                                      while($row=mysqli_fetch_array($resultados)){

                                        echo"<tr>";
                                            echo"<td>"; echo $row['id_curso']; echo"</td>";
                                            echo"<td>"; echo $row['nombre']; echo"</td>";
                                            echo"<td>"; echo $row['id_horario']; echo"</td>";
                                            echo"<td>"; echo $row['instru_asignado']; echo"</td>";

                                            echo"</tr>";

                                      }

                                      echo "</tbody>
                                      </table>";
                                      echo "<div>";
                                      echo "<div>";
?>




</body>
</html>