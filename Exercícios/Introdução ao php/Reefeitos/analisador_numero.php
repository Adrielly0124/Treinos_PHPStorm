<?php

$pares = 0;
$impares = 0;
$soma = 0;

for ($i = 1; $i <= 10; $i++) {
    $num = readline("digite o $i número: ");
    $soma += $num;

    if ($num %2 == 0) {
        $pares ++;
    }else {
        $impares++;
    }
}

$media = $soma / 10;
echo "números pares = $pares\n";
echo "impares = $impares\n";
echo "soma = $soma\n";
echo "media = $media\n";