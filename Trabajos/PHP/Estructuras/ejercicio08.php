<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // Comprueba si un numero esta comprendido entre 5 y 10 (lo que quiere decir que aprobamos el examen)
    $a = 8;

    switch ($a) {
        case $a > 5:
            echo "Insuficiente";
            break;
        case $a == 5:
            echo "Suficiente";
            break;
        case $a = 6:
            echo "Bien";
            break;
        case $a > 6 && $a < 9:
            echo "Notable";
            break;
        case $a > 8:
            echo "Sobresaliente";
            break;
        default:
            echo "Nota no válida";
            break;
    }
    ?>
</body>
</html>