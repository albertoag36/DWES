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

    if ($a < 10) {
        echo "Buenos días";
    }elseif ($a < 20) {
        echo "Buenas tardes";
    }else{
        echo "Buenas noches";
    }
    ?>
</body>
</html>