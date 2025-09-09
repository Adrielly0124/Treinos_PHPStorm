<?php

$horasTrabalhadas = readline("Digite a quantidade de horas trabalhadas nesse mês:");
$salarioPorHora = readline("Digite o valor do salario por hora:");

$calculo = $salarioPorHora * $horasTrabalhadas;

echo " A partir da quantidade de horas fornecisas e do valor recebiudo por hora, seu salário será de: R$$calculo";

