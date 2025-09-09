<?php

$pares = 0;
$impares = 0;
$soma = 0;

for ($i = 1 ; $i <= 10; $i++) {
    $numero = readline("Digite o $i número:");
    $soma += $numero;

    if ($numero % 2 == 0) {
        $pares++;
    }else {
        $impares++;
    }
}

$media = $soma / 10;
echo "A quantidade de números pares: $pares\n";
echo "A quantidade de números impares: $impares\n";
echo "A soma total é: $soma\n";
echo "A média é: $media\n";