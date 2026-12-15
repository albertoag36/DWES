<?php
    // Constantes
    const PI = 3.141592653589793;
    const E  = 2.718281828459045;

    $a = 25;
    $b = 5;

    echo "<h2>Calculadora científica</h2>";
    echo "a = $a &nbsp; b = $b<br><br>";

    echo "<h3>Operadores aritméticos</h3>";
    echo "$a + $b = " . ($a + $b) . "<br>";          // suma
    echo "$a - $b = " . ($a - $b) . "<br>";          // resta
    echo "$a * $b = " . ($a * $b) . "<br>";          // multiplicación
    echo "$a / $b = " . ($a / $b) . "<br>";          // división
    echo "$a % $b = " . ($a % $b) . "<br>";          // módulo (resto)
    echo "$a ** $b = " . ($a ** $b) . "<br>";        // potencia
    echo "intdiv($a, $b) = " . intdiv($a, $b) . "<br>"; // división entera
    echo "-$a = " . (-$a) . "<br>";                  // negación

    echo "<h3>Operadores de incremento / decremento</h3>";
    $c = $a;
    echo "\$c = $c<br>";
    echo "\$c++ (post-incremento) = " . $c++ . " → ahora \$c = $c<br>";
    echo "++\$c (pre-incremento) = " . ++$c . "<br>";
    echo "\$c-- (post-decremento) = " . $c-- . " → ahora \$c = $c<br>";
    echo "--\$c (pre-decremento) = " . --$c . "<br>";

    echo "<h3>Operadores de asignación compuesta</h3>";
    $d = $a;
    $d += $b; echo "\$d += $b → $d<br>";
    $d -= $b; echo "\$d -= $b → $d<br>";
    $d *= $b; echo "\$d *= $b → $d<br>";
    $d /= $b; echo "\$d /= $b → $d<br>";
    $d %= $b; echo "\$d %= $b → $d<br>";
    $d = 2;
    $d **= $b; echo "2 **= $b → $d<br>";

    echo "<h3>Constantes</h3>";
    echo "pi = " . PI . "<br>";
    echo "e = " . E . "<br>";

    echo "<h3>Funciones científicas</h3>";
    echo "Raíz cuadrada de $a = " . sqrt($a) . "<br>";
    echo "Valor absoluto de -$a = " . abs(-$a) . "<br>";
    echo "$a elevado a $b con pow() = " . pow($a, $b) . "<br>";
    echo "Seno de pi/2 = " . sin(PI / 2) . "<br>";
    echo "Coseno de pi = " . cos(PI) . "<br>";
    echo "Tangente de pi/4 = " . round(tan(PI / 4), 10) . "<br>";
    echo "Logaritmo neperiano de e = " . log(E) . "<br>";
    echo "Logaritmo base 10 de 1000 = " . log10(1000) . "<br>";
    echo "e elevado a 2 = " . exp(2) . "<br>";
    echo "Factorial de $b = " . array_product(range(1, $b)) . "<br>";
    echo "Redondeo de pi (2 decimales) = " . round(PI, 2) . "<br>";
    echo "Techo de e = " . ceil(E) . " &nbsp; Suelo de e = " . floor(E) . "<br>";
    echo "Área de un círculo de radio $b = " . (PI * $b ** 2) . "<br>";
?>