<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $frutas = array("Plátano", "Manzana", "Pera");
    array_push($frutas, "Naranja", "Mandarina", "Limón", "Lima");
    array_unshift($frutas, "Kiwi", "Fresas");
    $comidaNoSaludable = array("Pizza","Hamburguesa","Chocolate");
    $comida = array_merge($frutas , $comidaNoSaludable);
    var_dump($comida);
    ?>
</body>

</html>