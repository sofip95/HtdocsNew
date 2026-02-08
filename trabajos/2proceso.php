<?php
function letra(){
    $let=$_GET['let'];
    if ($let === strtolower($let)) {
        echo "<center> La letra ingresada es minúscula</center>";
    }
    else {
        echo"<center> La letra ingresada es mayúscula</center>";
    }
}
letra();
?>