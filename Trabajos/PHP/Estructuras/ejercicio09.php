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

        "0" => "Insuficiente",
        "1" => "Insuficiente",
        "2" => "Insuficiente",
        "3" => "Insuficiente",
        "4" => "Insuficiente",
        "5" => "suficiente",
        "6" => "Bien",
        "7" => "Notable",
        "8" => "Notable",
        "9" => "Sobresaliente",
        "10" => "Sobresaliente",
        default => "Sin nota",
    }
        ?>
</body>

</html>