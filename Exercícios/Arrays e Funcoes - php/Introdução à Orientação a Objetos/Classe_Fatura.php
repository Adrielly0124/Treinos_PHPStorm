<?php

class Fatura {
    public $numItem;
    public $descricaoItem;
    public $quantidadeComprada;
    public $valorUnitario;

    public function __construct($numItem, $descricaoItem, $quantidadeComprada, $valorUnitario){
        $this->numItem = $numItem;
        $this->descricaoItem = $descricaoItem;
        $this->quantidadeComprada = $quantidadeComprada;
        $this->valorUnitario = $valorUnitario;
    }
    public function valorTotal(){
        return $this->quantidadeComprada * $this->valorUnitario;
    }
}

$fatura = new Fatura(101, "Teclado Mecânico", 2, 150.00);
echo "Número do Item: " . $fatura->numItem . "\n";
echo "Descrição: " . $fatura->descricaoItem . "\n";
echo "Quantidade comprada: " . $fatura->quantidadeComprada . "\n";
echo "Preço unitário: R$ " . number_format($fatura->valorUnitario, 2, ',', '.') . "\n";
echo "Valor total da fatura: R$ " . number_format($fatura->valorTotal(), 2, ',', '.');
