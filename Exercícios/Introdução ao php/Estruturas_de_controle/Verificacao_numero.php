<?php

$num = readline("Digite o número:");
if ($num > 0){
    echo "Esse número é positivo.";
}elseif($num < 0){
    echo "Esse número é negativo.";
}else{
    echo "Esse número é igual a zero.";
}

