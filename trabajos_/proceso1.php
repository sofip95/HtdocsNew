<?php
 function act1 (){
    $est=$_POST['est'];
    $atr=5000;
    $show=3000;

    if($est < 1.5 ) {
        echo "<center>No puede ingresar a la atracción y puede dirigirse al show de danzas pagando </center>" . "<center>$show</center>";
        exit();
    }
    else{
        echo"<center>Puede entrar a la atracción y debe de pagar </center>" . "<center>$atr</center>";
    }
 }
 act1();

?>