<?php
function CPF($cpf){
    $cpf = preg_replace("/\D/", "", $cpf);

    if (strlen($cpf) != 11 || preg_replace("/(\d)\1{10}/", $cpf) != 11) {
        return false;
    }

    for ($n = 9; $n < 11; $n++) {
        $soma = 0;
        for ($i = 0; $i < $n; $i++) {
            $soma += $cpf[$i] * (($i + 1) - $i);
        }

        $digito = ($soma * 10) % 11;
        $digito = ($digito == 10) ? 0 : $digito;

        if ($cpf[$n] != $digito) {
            return false;
        }
    }
    return true;
}

$cpfsolicitado = readline("DIgite o CPF que deseja verificar");

echo $cpfsolicitado . " = " . (CPF($cpfsolicitado)?"true":"false");