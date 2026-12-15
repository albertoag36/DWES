<?php
// 1. Recogida de datos
$nombre = $_POST['nombre'];
// 2. Validacion de datos
//  a) Seguridad: evitamos la inyeccion de código malicioso
//  b) Precision: aseguramos que los datos son correctos y completos
//  c) Mejora la experiencia de nuestros/as usuarios/as:
//      permite identificar los errores antes de enviar el formulario
// 2.1. Validacion Basica: comprobamos que los valores que tiene que introducir estan rellenados
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    if(empty($nombre)) {
        echo "El campo nombre es obligatorio.";
    }
}
// 2.2. Validacion con filtros
$email = $_POST['e-mail'];
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "El email no es válido.";
}
// 2.3. Evitacion de las inyecciones de codigo -> "Sanitizar" las entradas de informacion
$usuario = htmlspecialchars($_POST['usuario']);

// 2.4. Validacion en la subida de archivos
//  a) Verificar el tipo de archivo enviado
//      Ejemplo: subida de imagenes 
$tiposdearchivospermitidos = ['image/jpeg', 'image/png'];
if (!in_array($archivo['type'], $tiposdearchivospermitidos)) {
    echo "Tipo de archivo no permitido.";
}
//  b) Limitar el tamaño permitido de los archivos enviados a traves del formulario para evitar problemas

// 3. Procesamiento de datos
echo "Hola $nombre";
echo "Hola $e-mail";
?>