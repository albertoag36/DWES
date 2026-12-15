<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fecha de inicio y de final</title>
</head>
<body>
    <?php
    //Dias de clase antes de las vacaciones de navidad
    $fechaincio = strtotime("Wednesday");
    $fechafin = strtotime("+5 week",$fechaincio);
    //Imprimimos las fechas:
    while($fechaincio < $fechafin){
        echo date("d M", $fechaincio)."<br>";
        $fechaincio = strtotime("+1 week",$fechaincio);
    }
    ?>
</body>
</html>