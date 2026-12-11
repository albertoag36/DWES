<?php

$anoCreacion = 2026;
$anoActual = date("Y");

if ($anoCreacion == $anoActual) {
    echo "&copy".$anoCreacion. " Sergio Caramazana Ibarlucea";
}else{
    echo "&copy".$anoCreacion."-".$anoActual." Sergio Caramazana Ibarlucea";
}

?>