<?php

function auntenticarCPF($CPF){
    $CPF = preg_replace('/\D/', "", $CPF);

    if(strlen($CPF) != 11 || preg_match("/^(\d)\1{10}$/", $CPF)){
        return false;
    }

    for ($n = 9; $n < 11; $n++) {
        $soma = 0;
        for ($i = 0; $i < $n; $i++) {
            $soma += $CPF[$i] * (($n + 1) - $i);
        }
        $digitos = ($soma * 10) % 11;
        $digitos = ($digitos == 10) ? 0 : $digitos;

        if ($CPF[$n] != $digitos){
            return false;
        }
    }
    return true;
}

$cpfPedido = readline("Digite o CPF para validação:");
echo "$cpfPedido" . "=" . (autenticarCPF($cpfPedido) ? "true" : "false");