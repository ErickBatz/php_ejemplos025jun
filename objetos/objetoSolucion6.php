<?php
    require_once("../clases/solucion6.php");
    $solucion6 = new Solucion6();

    $solucion6->setOpcion($_POST["palabras"]);
    if(isset($_POST["btn_primerDigito"])){
        $solucion6->motrarPrimerDigito();
    }
    if(isset($_POST["btn_ultimoDigito"])){
        $solucion6->motrarUltimoDigito();
    }
    if(isset($_POST["btn_caracteres"])){
        $solucion6->mostrarCaracteres();
    }

?>
