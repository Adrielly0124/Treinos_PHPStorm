<?php

$numero = readline("Digite um número:");

for($i = 1; $i <= $numero; $i++){
    $tabuada = $numero * $i;
    echo "$numero x $i = $tabuada\n";
}

