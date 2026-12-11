<?php
//String
$a = "Hola";
var_dump($a);
echo "<br>";

//Integer
$b = 8;
var_dump($b);
echo "<br>";

//Float
$c = 8.1;
var_dump($c);
echo "<br>";

//Boolean
$d = true;
var_dump($d);
echo "<br>";

//Null
$e = null;
var_dump($e);
echo "<br>";

//Array
$semana = ["Lunes","Martes","Miércoles","Jueves","Viernes","Sábado","Domingo"];
var_dump($semana);
echo "<br>";

//Object
class Car {
    //Atributos
    //Otros
    public $color;
    public $model;
    //Metodos
    public function __construct($color, $model) {
        $this->color = $color;
        $this->model = $model;
}
}
?>