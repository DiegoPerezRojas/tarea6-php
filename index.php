<?php
require_once "src/Calculadora.php";

$calc = new Calculadora();

echo "Suma: " . $calc->sumar(5, 3) . "<br>";
echo "Resta: " . $calc->restar(5, 3);