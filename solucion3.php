<?php

    $num1 = $_GET["num_primero"];
    $num2 = $_GET["num_segundo"];
    $num3 = $_GET["num_tercero"];

 if ($num1 >= $num2 && $num1 >= $num3) {
    $mayor = $num1;

    if ($num2 >= $num3) {
        $medio = $num2;
        $menor = $num3;
    } else {
        $medio = $num3;
        $menor = $num2;
    }
} else if ($num2 >= $num1 && $num2 >= $num3) {
    $mayor = $num2;

    if ($num1 >= $num3) {
        $medio = $num1;
        $menor = $num3;
    } else {
        $medio = $num3;
        $menor = $num1;
    }
} else {
    $mayor = $num3;

    if ($num1 >= $num2) {
        $medio = $num1;
        $menor = $num2;
    } else {
        $medio = $num2;
        $menor = $num1;
    }
}

echo "Mayor: " . $mayor . "<br>";
echo "Medio: " . $medio . "<br>";
echo "Menor: " . $menor;


?>