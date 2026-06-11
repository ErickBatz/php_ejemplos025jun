<?php
    require_once("../clases/Solucion5.php");
    $solucion5 = new Solucion5();

    $solucion5->setNumInicio($_POST["numero_inicio"]);
    $solucion5->setNumFinal($_POST["numero_fin"]);
    
    //isset verificamos si se creo (se dio click) en btn generar 
    if(isset($_POST["calcular_pares"])){
        $solucion5->calcularNumeros();
    }
    if(isset($_POST["calcular_mayor_menor"])){
        $solucion5->verificarMayorMenor();
    }

?>