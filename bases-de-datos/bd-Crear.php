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

//II. Crear  la conexión
//1.mysqli
$conn = new mysqli($servername, $username, $password);

//1.1 Checkear (comprobar) la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
echo "Conexión establecida correctamente :)";

//III. Crear base de datos
$sql = "CREATE DATABASE dbname";
if ($conn -> query($sql) == TRUE) {
    echo "Base de datos creada correctamente :)";
}else {
    echo "Error: No se puede crear la base de datos :'(";
}

//IV. Cerrar la conexión
$conn -> close();