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
    $i = 1;
    while ($i < 11) {
        if ($i < 5)
            continue;
        if ($i == 5)
            break;
        echo $i;
        $i++;
    }

    ?>
</body>

</html>