<?php
    /*echo permite mostrar o imprimir informacion  */
    /*todas las lienas finalizan con ; */
    echo("hola");
    
    /*al igual que js, php es un lenguaje dinamico, es decir la variable no necesitan ser declaradas antes de 
    utilizarlas*/
    $nombre = "Erick Batz";
    /*. es para concatenar */
    echo("<br>bienvenido". $nombre);
    /* las variables inician con signo de dolar $*/
    $num1 = 50;
    $num2 = 20;
    $suma = $num1 + $num2;
    echo("<br>");
    
    if ($suma>100){
        echo("la suma es mayor a 100");
    }
    else {
        echo("suma no es mayor a 100");
    }
    echo("<br> Numeros Continuos");
    for($i = 1; $i<=10; $i++){
        echo("<br>".$i);
    }

?>