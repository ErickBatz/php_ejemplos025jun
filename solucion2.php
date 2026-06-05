<?php
$numero = $_GET["num_valor"];

if ($numero < 0) {
    echo "numero negativo";
} else if ($numero > 0) {
    echo "numero es positivo";
} else {
    echo "el numero es neutro";
}

?>