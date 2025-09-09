<?php

function registrarLog($mensagem, $nivel){
    $dataHora = date('Y-m-d H:i:s');
    $linha = "[$dataHora] [$nivel]$mensagem" . PHP_EOL;
    file_put_contents('sistema.log', $linha, FILE_APPEND);
    echo "Log registrado com sucesso!\n";
}
do {
    echo "=== Sistema de Log ===\n";
    $mensagem = readline("Digite a mensagem de log: ");
    $nivel = readline("Digite o nível de log entre as opções (INFO, WARNING, ERROR): ");

    registrarLog($mensagem, strtoupper($nivel));

    $continuar = strtolower(readline("Deseja registrar outro log? (s/n):"));

}while ($continuar === "s");

echo "FInalizado! Verifique o arquivo\n";
