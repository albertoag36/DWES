<?php
//-----------------------------------
//Conexión a la base de datos
//-----------------------------------
//I. Datos para realizar la conexión
//1. Servidor
$servername = "localHost";
//2. Usuario
$username = "username";
//3. Clave
$password = "password";
//4. Base de datos
$dbname = "mydb";

//II. Crear  la conexión
//1.mysqli
$conn = new mysqli($servername, $username, $password);

//1.1 Checkear (comprobar) la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
echo "Conexión establecida correctamente :)";

//III. Insertar Datos
$sql = "INSERT INTO users(firstname,lastname,email)
VALUES(Sergio,Caramazana,wdv03636@educastur.es)";
//Comprobación
if ($conn -> query($sql) == TRUE) {
    echo "Datos insertados correctamente :)";
}else {
    echo "Error: No se puede insertar los datos :'(";
}

//IV. Cerrar la conexión
$conn -> close();