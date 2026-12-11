//Recogemos los datos del formulario
//1. Nombre de la persona
// echo $_GET["nombre"];
// echo ", te doy la bienvenida a mi sitio web";
//E-mail
// echo "Te enviaré unos boletines de suscripción a: ";
// echo $_GET["e-mail"];
<?php
//Recogemos los datos del formulario
//1. Nombre de la persona
echo $_POST["nombre"];
echo ", te doy la bienvenida a mi sitio web";
//E-mail
echo "Te enviaré unos boletines de suscripción a: ";
echo $_POST["e-mail"];
?>