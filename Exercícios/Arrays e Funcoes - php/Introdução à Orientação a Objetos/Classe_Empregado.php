<?php
class Empregado {
    public $nome;
    public $sobrenome;
    public $salarioMensal;

    // Construtor para inicializar os atributos
    public function __construct($nome, $sobrenome, $salarioMensal) {
        $this->nome = $nome;
        $this->sobrenome = $sobrenome;
        $this->salarioMensal = $salarioMensal;
    }
    public function salarioAnual() {
        return $this->salarioMensal * 12;
    }
    public function aumentarSalario() {
        $this->salarioMensal *= 1.10; // aumenta 10%
    }
}

$empregado = new Empregado("João", "Martinati", 15000);

echo "Salário anual antes do aumento: R$ " . number_format($empregado->salarioAnual(), 2, ',', '.') . "\n";

$empregado->aumentarSalario();

// Exibindo o salário anual após o aumento
echo "Salário anual após o aumento: R$ " . number_format($empregado->salarioAnual(), 2, ',', '.');

