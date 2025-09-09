<?php

$num = readline("Digite um número real: ");

$inteira = intval($num);

$fracionaria = $num - $inteira;

echo "A parte inteira do número $num é: $inteira\n";
echo "A parte fracionária do número $num é: $fracionaria\n";
