<?php

$n1 = $_POST["n1"];
$n2 = $_POST["n2"];
$op = $_POST["operacion"];

switch($op){
    case "+":
        $resultado = $n1 + $n2;
        break;
    case "-":
        $resultado = $n1 - $n2;
        break;
    case "*":
        $resultado = $n1 * $n2;
        break;
    case "/":
        $resultado = $n1 / $n2;
        break;
}

echo "Resultado " .$resultado;

?>