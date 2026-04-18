<?php

/**
 * Clase Calculadora
 *
 * Permite realizar operaciones matemáticas básicas.
 *
 * @author Diego Perez
 * @version 2.0
 */
class Calculadora {

    /**
     * Suma dos números
     *
     * @param float $a Primer número
     * @param float $b Segundo número
     * @return float Resultado de la suma
     */
    public function sumar($a, $b) {
        return $a + $b;
    }

    /**
     * Resta dos números
     *
     * @param float $a Primer número
     * @param float $b Segundo número
     * @return float Resultado de la resta
     */
    public function restar($a, $b) {
        return $a - $b;
    }

    /**
     * Multiplica dos números
     *
     * @param float $a Primer número
     * @param float $b Segundo número
     * @return float Resultado de la multiplicacion
     */
    public function multiplicar($a, $b) {
        return $a * $b;
    }
}