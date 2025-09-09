<?php

$reais = readline("Digite o valor:");
$taxa = 5.42;
$conversao = $reais / $taxa;

if($conversao == 1){
    echo "R$ $reais = $conversao dólar";
}else {
    echo "R$ $reais = $conversao dólares";
}