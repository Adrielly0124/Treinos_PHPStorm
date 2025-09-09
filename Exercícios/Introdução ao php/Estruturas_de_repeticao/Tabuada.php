<?php

$num = readline("Digite o numero: ");

for ($i = 1; $i <= 10; $i++) {
    $resultado = $num * $i;
    echo "$num x $i = $resultado\n";
}