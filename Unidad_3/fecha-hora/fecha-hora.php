<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fecha-Hora</title>
</head>
<body>
    <?php 
        date_default_timezone_set("Europe/Madrid");
        echo "La fecha y hora actual es ".date("d-m-Y H:i:s")."<br>";
        date_default_timezone_set("Atlantic/Canary");
        echo "La fecha y hora actual es ".date("d-m-Y H:i:s")."<br>";

        //Tiempo Unix (desde el 1 de enero de 1970 a las 00:00 horas GMT)
        //GMT: Greenwich Mean Time (Hora media de Greenwich)
        //mktime (hour, minute, second, month, day, year)
        $d = mktime(0,0,0,11,16,2026);
        echo "Hay ".date("l", $d)." dias (unix) desde el 1 de enero de 1970"."<br>";
        //time()
        //Esta funcion devuelve la hora actual como una marca de tiempo Unix
        echo "Ahora son: ".time()."<br>";
        
        //Formato para el timestamp
        $t = time();
        $tiempoActual = date("d-m-Y H:i:s", $t);
        echo "La fecha y hora actual es: ".$tiempoActual."<br>";
    ?>
</body>
</html>