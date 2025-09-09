<?php
class Empregado{
    public $nome;
    public $sobrenome;
    public $salarioMensal;

    public function __construct($nome, $sobrenome, $salarioMensal){
        $this->nome = $nome;
        $this->sobrenome = $sobrenome;
        $this->salarioMensal = $salarioMensal;
    }

    public function SalarioAnual(){
        return $this->salarioMensal * 12;
    }

    public function aumentoSalarial(){
        $this->salarioMensal *=1.10;
    }
}

$empregado = new Empregado("João", "Martinati", 10000);

echo "Salário anual: " . number_format($empregado->SalarioAnual(), 2, ',', '.'). PHP_EOL;

$empregado->aumentoSalarial();
echo "Salário anual após o aumento: R$ " . number_format($empregado->SalarioAnual(), 2, ',', '.') . PHP_EOL;