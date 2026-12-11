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

//III. Crear tabla
$sql = "CREATE TABLE users(
    id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(30) NOT NULL,
    lastname VARCHAR(30) NOT NULL,
    email VARCHAR(30),
)";
//Comprobación
if ($conn -> query($sql) == TRUE) {
    echo "Tabla creada correctamente :)";
}else {
    echo "Error: No se puede crear la tabla :'(";
}

//IV. Cerrar la conexión
$conn -> close();