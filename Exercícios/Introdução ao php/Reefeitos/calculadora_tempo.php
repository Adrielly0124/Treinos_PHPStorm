<?php

$segundosfornecidos = readline("Digite um tempo em segundos:");

$segundos = $segundosfornecidos;
$semanas = intdiv($segundos, 604800);
$segundos %= 604800;

$dias = intdiv($segundos, 86400);
$segundos %= 86400;

$dias = intdiv($segundos, 86400);
$segundos %= 86400;

$horas = intdiv($segundos, 3600);
$segundos %= 3600;

$minutos = intdiv($segundos, 60);
$segundos %= 60;

echo" $segundos|ornecidos segundos é igual a: $semanas semanas, $dias dias, $horas horas, $minutos minutos e $segundos segundos";

