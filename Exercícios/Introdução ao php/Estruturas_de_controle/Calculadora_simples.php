<?php

$operacao = readline("Digite a operação que você deseja realizar: ");
$num1 = readline("Digite o primeiro número: ");
$num2 = readline ("Digite o segundo número: ");

if ($operacao == "Soma"){
    echo $num1 + $num2;
}elseif ($operacao == "Subtração"){
    echo $num1 - $num2;
}elseif ($operacao == "Multiplicação"){
    echo $num1 * $num2;
}elseif ($operacao == "Divisão"){
    echo $num1 / $num2;
}else {
    echo "Essa operação não é válida";
}

exit();

/**Também pode ser feita dessa forma*/

echo "1. Soma\n2. Subtração\n3. Multiplicação\n4. Divisão\n";
$operacao = readline("Digite a operação que você deseja realizar:");
$num1 = readline("Digite o primeiro número: ");
$num2 = readline ("Digite o segundo número: ");
if ($operacao == "1"){
    echo $num1 + $num2;
}elseif ($operacao == "2"){
    echo $num1 - $num2;
}elseif ($operacao == "3"){
    echo $num1 * $num2;
}else {
    echo $num1 / $num2;
}
