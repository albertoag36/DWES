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
    $nota = 9;

    $resultado = match ($nota) {

        0,1,2,3,4 => "Insuficiente",
        "5" => "suficiente",
        "6" => "Bien",
        "7","8" => "Notable",
        "9","10" => "Sobresaliente",
        default => "Sin nota",
    };

    echo $resultado;
        ?>
</body>

</html>