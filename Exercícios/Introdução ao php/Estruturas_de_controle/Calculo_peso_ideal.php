<?php

$altura = readline("Digite a sua altura: ");
$sexo = readline("Digite o seu gênero: ");

if ($sexo == "Masculino"){
    $pesoMasc = (72.7 * $altura) - 58;
    echo $pesoMasc;
}elseif ($sexo == "Feminino"){
    $pesoFem = (62.1 * $altura) - 44.7;
    echo $pesoFem;
}
