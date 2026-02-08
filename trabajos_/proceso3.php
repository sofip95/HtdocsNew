<?php
function act3 (){
    $vc=$_POST['vc'];
$ds1= $vc - ($vc * 0.15);
$ds2= $vc - ($vc * 0.08);
if($vc < 80000){
    echo"<center>El descuento es del 8% y el valor a pagar es de : </center>" . "<center>$ds2</center";
    exit();
}
else {
    echo"<center>El descuento es del 15% y el valor a pagar es de: </center>" . "<center>$ds1</center>";
}
}
act3();
?>