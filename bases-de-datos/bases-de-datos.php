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

//II. Crear y cerrar la conexión
//1.mysqli
$conn = new mysqli($servername, $username, $password, $dbname);

//1.1 Checkear (comprobar) la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
echo "Conexión establecida correctamente :)";

//1.2. Cerrar la conexión
//a) Programación Estructurada/Modular
mysqli_close($conn);
//b) programación orientada a Objetos
$conn -> close();

//2.PDO
try {
    $conn = new PDO("musql:host=$servername;dbname=$dbname", $username, $password);
    // 2.1. Checkear (comprobar) la conexión   //ATTR_ERRMODE_EXCEPTION
    //a) Versiones anteriores a PHP 8.0
    $conn -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    //b) Versiones iguales o posteriores a PHP 8.0
    $conn -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "Conexión establecida correctamente :)";
    }catch (PDOException $e) {
    echo "Conexión fallida: " . $e -> getMessage();
}
$conn = null;