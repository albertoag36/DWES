<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    // $finde = ["Sábado", "Domingo"];
    $finde = [
        0 => "Sábado",
        1 => "Domingo"
    ];
    $finde = [];
    $finde[0] = "Sábado";
    $finde[1] = "Domingo";

    $finde["S"] = "Sábado";
    $finde["D"] = "Domingo";

    $mix = [];
    $mix[0] = "cadena";
    $mix[1] = 1;
    $mix[2] = 1.5;
    $mix["tres"] = 3;
    ?>
</body>

</html>