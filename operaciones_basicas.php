<?php
    echo "operaciones basicas";
    $num1 = $_GET["num_1"];
    $num2 = $_GET["num_2"];

    /*isset ayuda a verificar que elemento mando datos dentro del html */
    if(isset($_GET["btn_suma"])){
        $operacion = $num1 + $num2;
        echo "<br>";
        echo "la suma es: ".$operacion;
    }
    if(isset($_GET["btn_resta"])){
        $operacion = $num1 - $num2;
        echo "<br>";
        echo "la resta  es: ".$operacion;
    }
       if(isset($_GET["btn_division"])){
        $operacion = $num1 / $num2;
        echo "<br>";
        echo "la divison  es: ".$operacion;
    }
       if(isset($_GET["btn_multi"])){
        $operacion = $num1 * $num2;
        echo "<br>";
        echo "la multiplicacion es: ".$operacion;
    }
    
?>