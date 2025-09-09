<?php
function gerarNumero() {
    $numeros = [];
    for ($i = 1; $i <= 20; $i++) {
        $numeros[] = rand(1, 50);
    }
    return $numeros;
}
function numerosPares($array){
    echo "Números pares:";
    foreach ($array as $numero) {
        if ($numero % 2 == 0) {
            echo $numero . "";
    }
  }
    echo "\n";
}
function maiorNumero($array){
    $maior = max($array);
    echo "Maior número da lista gerada: $maior \n";
}
function ordemCrescente($array){
    sort($array);
    echo "Lista de número em ordem crescente:" . implode("-",$array) . "\n";
}
$listaDeNumeros = gerarNumero();
echo "Lista de Números gerados:" . implode("-", $listaDeNumeros) . "\n";
numerosPares($listaDeNumeros)."\n";
maiorNumero($listaDeNumeros)."\n";
ordemCrescente($listaDeNumeros)."\n";



