<?php
class coche{
    public $matricula;
    public $marca;
    public $modelo;
    public $color;
}
function setMatricula($matricula){
    $this->$matricula = $matricula;
}
function setMarca($marca){
    $this->$marca = $marca;
}
function setModelo($modelo){
    $this->$modelo = $modelo;
}
function setColor($color){
    $this->$color = $color;
}
function getMatricula(){
    echo $this->$matricula;
}
function getMarca(){
    echo $this->$marca;
}
function getModelo(){
    echo $this->$modelo;
}
function getColor(){
    echo $this->$color;
}
?>