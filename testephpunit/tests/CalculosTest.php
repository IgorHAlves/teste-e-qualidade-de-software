<?php
require("./src/libs/Calculos.php");

use PHPUnit\Framework\TestCase;

class CalculosTest extends TestCase
{
    public function testAdd()
    {
        $calc = new Calculos();
        $this->assertEquals($calc->add(3, 8), 11);
    }

    public function testMult()
    {
        $calc = new Calculos();
        $this->assertEquals($calc->mult(6, 4), 24);
    }

    public function testSub()
    {
        $calc = new Calculos();
        $this->assertEquals($calc->sub(9, 3), 6);
    }

    public function testDiv()
    {
        $calc = new Calculos();
        $this->assertEquals($calc->div(10, 2), 5);
    }
}
