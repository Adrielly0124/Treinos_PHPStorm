<?php

class Fatura{
    public $numItem;
    public $descricaoItem;
    public $quantComprada;
    public $precoUnitario;

    public function __construct($numItem, $descricaoItem, $quantComprada, $precoUnitario){
        $this->numItem = $numItem;
        $this->descricaoItem = $descricaoItem;
        $this->quantComprada = $quantComprada;
        $this->precoUnitario = $precoUnitario;
    }

    public function ValorTotal(){
        return $this->quantComprada * $this->precoUnitario;
    }
}

$fatura = new Fatura(01, "Cadeira Gamer", 2, 2000 );
echo "Número do item: " . $fatura->numItem . PHP_EOL;
echo "Descrição do item: " . $fatura->descricaoItem . PHP_EOL;
echo "Quantidade comprada: " . $fatura->quantComprada . PHP_EOL;
echo "Preço unitário: R$" . number_format($fatura->precoUnitario, 2, ',', ".") . PHP_EOL;
echo "Valor total da Fatura: R$" . number_format($fatura->ValorTotal(), 2, ',', '.');