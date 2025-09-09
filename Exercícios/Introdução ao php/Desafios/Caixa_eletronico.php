<?php

$saque = readline("Digite o valor do saque:");

$n100 = intdiv($saque, 100);
$saque %= 100;
$n50 = intdiv($saque, 50);
$saque %= 50;
$n10 = intdiv($saque, 10);
$saque %= 10;
$n5 = intdiv($saque, 5);
$saque %= 5;

echo "Para um saque nesse valor, a quantidade de notas de R$100 reais é de : $n100 \n";
echo "Para um saque nesse valor, a quantidade de notas de R$50 reais é de : $n50 \n";
echo "Para um saque nesse valor, a quantidade de notas de R$10 reais é de : $n10 \n";
echo "Para um saque nesse valor, a quantidade de notas de R$5 reais é de : $n5 \n";

if ($saque > 0){
    echo "O valor restante não pode ser sacado: R$ $saque \n";
}


