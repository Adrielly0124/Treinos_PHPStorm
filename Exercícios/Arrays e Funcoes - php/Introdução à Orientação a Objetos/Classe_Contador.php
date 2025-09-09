<?php

class Contador {
    private $valor;
    public function _constructor(){
        $this->valor = 0;
    }
    public function zerar(){
        $this->valor = 0;
    }
    public function incrementar(){
        $this->valor++;
    }
    public function getValor(){
        return $this->valor;
    }
}

$contador = new Contador();

echo "Valor inicial: " . $contador->getValor() . "\n";
$contador->incrementar();
$contador->incrementar();
echo "Após incrementar 2x: " . $contador->getValor() . "\n";

$contador->zerar();
echo "Após zerar: " . $contador->getValor() . "\n";


