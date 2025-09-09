<?php

$numero = readline("Digite um número:");
$fatorial = 1;

for ($i = 1; $i <= $numero; $i++) {
    $fatorial *= $i;
}
echo "o fatorial de $numero = $fatorial\n";

