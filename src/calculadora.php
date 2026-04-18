<?php

/**
 * Clase Calculadora
 *
 * Permite realizar operaciones matemáticas básicas.
 *
 * @author Diego Perez
 * @version 1.0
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
}