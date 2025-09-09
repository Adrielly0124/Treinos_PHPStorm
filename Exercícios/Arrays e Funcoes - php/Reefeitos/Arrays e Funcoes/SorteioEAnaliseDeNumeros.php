<?php

function geraNumero(){
    $numeros=[];
    for ($i=1; $i<=20; $i++){
        $numeros[]=rand(1,50);
    }
    return $numeros;
}
function numPar($array){
    echo "Números pares: ";
    foreach ($array as $numero){
        if ($numero % 2 == 0){
            echo $numero . " ";
        }
    }
    echo "\n";
}

function maiorNum($array){
    $maior = max($array);
    echo "O maior número da lista gerada é: $maior \n";
}

function ordernar($array){
    sort($array);
    echo "Lista dos números em ordem crescente: " . implode("-", $array) . "\n";
}

$listaDeNumeros = geraNumero();
echo "Lista de Números gerados:" . implode("-", $listaDeNumeros) . "\n";
numPar($listaDeNumeros) . "\n";
maiorNum($listaDeNumeros) . "\n";
ordernar($listaDeNumeros) . "\n";