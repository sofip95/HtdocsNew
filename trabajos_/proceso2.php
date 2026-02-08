<?php
function act2 (){
    $vd=$_GET['vd'];
$boni1= ($vd * 0.2) + $vd;
$boni2= ($vd * 0.05) + $vd;
if ($vd < 200000) {
    echo"<center>La bonificacion es del 5% sobre la venta realizada y el pago con bonificación es de: </center> " . "<center>$boni2</center>";
    exit();
}
else {
    echo "<center>La bonificación es del 20% sobre la venta realizada y el pago con bonificación es de: </center> ". "<center>$boni1
</center>"; }
}
act2();
?>