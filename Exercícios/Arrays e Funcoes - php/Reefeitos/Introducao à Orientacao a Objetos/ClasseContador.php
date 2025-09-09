<?php
class Contador{
    private $valor;

    public function __construct(){
        $this->valor = 0;
    }
    public function zerar()
    {
        $this->valor = 0;
    }
    public function incrementar()
    {
        $this->valor++;
    }
    public function getValor(){
        return $this->valor;
    }
}

$contador = new Contador();
echo "Valor inicial: " . $contador->getValor() . PHP_EOL;

$contador->incrementar();
$contador->incrementar();

echo "Valor final: " . $contador->getValor() . PHP_EOL;

$contador->zerar();
echo "Valor após zerar: " . $contador->getValor() . PHP_EOL;

