<?php

function recebeMensagem($mensagem, $nivel){
    $dataHora = date('d/m/Y H:i:s');
    $linha = "[$dataHora][$nivel] $mensagem" . PHP_EOL;
    file_put_contents("log.txt", $linha, FILE_APPEND);
    echo "Log registrado com sucesso!" . PHP_EOL;
}
do{
    echo "=== Sistema Log ===" . PHP_EOL;
    $mensagem = readline("Digite a mensagem desejada de log: ");
    $nivel = readline("Digite a mensagem desejada de log entre as opçõe(INFO, ERROR, WARNING): ");

    recebeMensagem($mensagem, strtoupper($nivel));

    $continuar = strtolower(readline("Deseja registrar outro log? (s/n): "));
}while($continuar === "s");

echo "Finalizado com sucesso!" . PHP_EOL;