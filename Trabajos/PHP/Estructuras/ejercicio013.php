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
    for ($i = 0; $i >= 0; $i--) {
        if ($i == 5)
            break;
        if ($i == 7)
            continue;
        echo $i;
    }
    ?>
</body>

</html>