<?php

class Calculos
{
    public function add(int $numero1, int $numero2)
    {
        return $numero1 + $numero2;
    }

    public function mult(int $numero1, int $numero2)
    {
        return $numero1 * $numero2;
    }

    public function sub(int $numero1, int $numero2)
    {
        return $numero1 - $numero2;
    }

    public function div(int $numero1, int $numero2)
    {
        if ($numero1 > 0 && $numero2 > 0) {

            return $numero1 / $numero2;
        }
    }

    public function areaTrianguloEquilatero($ladoA, $ladoB, $ladoC)
    {
        if (($ladoA + $ladoB + $ladoC) / 3 == $ladoA) {
            return ($ladoA * $ladoB) / 2;
        }
    }

    public function areaTrianguloIsosceles($ladoA, $ladoB, $ladoC)
    {
        if (($ladoA == $ladoB && $ladoA != $ladoC)|| $ladoB == $ladoC || $ladoA == $ladoC) {
            return ($ladoA * $ladoB) / 2;
        }
    }
}
