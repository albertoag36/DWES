<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $finde = array("6" => "Sábado","7" => "Domingo");
    var_dump( $finde );
    // echo $finde["6"];
    // $finde["7"] = "Domingo";
    // var_dump( $finde );
    foreach ($finde as $dias => $dia) {
        echo "$dias : $dia <br>";
    }
    ?>
</body>

</html>