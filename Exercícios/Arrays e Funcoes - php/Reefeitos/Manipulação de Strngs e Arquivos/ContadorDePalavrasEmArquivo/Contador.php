<?php

$texto = file_get_contents('contador.txt');

$texto = strtolower($texto);

$texto = preg_replace('/[^a-z0-9]+/', " ", $texto);

$texto = explode(" ", $texto);

$contagem = [];

foreach ($texto as $palavras){
    if ($palavras == "") continue;
        if(isset($contagem[$palavras])){
            $contagem[$palavras]++;
        }else {
            $contagem[$palavras] = 1;
        }
}
ksort($contagem);

foreach ($contagem as $palavras => $valor){
    echo "$palavras - $valor vezes" . PHP_EOL;
}