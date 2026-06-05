<?php
/*recibir elementos del formulario */
$nombre = $_GET["txt_nombre"];
$curso = $_GET["txt_curso"];
$nota1 = $_GET["num_nota1"];
$nota2 = $_GET["num_nota2"];
$nota3 = $_GET["num_nota3"];
$nota4 = $_GET["num_nota4"];
$nota5 = $_GET["num_nota5"];

/*creamos las operaciones solicitadas*/
$promedio = ($nota1+$nota2+$nota3+$nota4+$nota5)/5;
echo "nombre : ".$nombre ."<br> curso:". $curso. "<br> promedio".$promedio;
?>