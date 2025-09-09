<?php

$tempo= readline("Digite o valor em segundos:");

$segundos = $tempo;
$semanas = intdiv($segundos,604800);
$segundos %= 604800;

$dias = intdiv($segundos,86400);
$segundos %= 86400;

$horas = intdiv($segundos,3600);
$segundos %= 3600;

$minutos = intdiv($segundos,60);
$segundos %= 60;

echo "$tempo segundo é igual a: $semanas semanas, $dias dias, $horas horas, $minutos minutos, $segundos segundos";

