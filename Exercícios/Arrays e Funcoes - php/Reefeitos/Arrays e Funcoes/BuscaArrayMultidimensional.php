<?php

$clientes = [
    [
    "id" => 1,
    "nome" => "João Vitor Martinati",
    "email" => "joao@gmail.com",
    "telefone" => "(11) 11111-1111"
    ],
    [
        "id" => 2,
        "nome" => "Maria Souza",
        "email" => "maria@gmail.com",
        "telefone" => "(22) 22222-2222"
    ],
    [
        "id" => 3,
        "nome" => "Clara Oliveira",
        "email" => "clara@gmail.com",
        "telefone" => "(33) 33333-3333"
    ]
];
function buscaCliente($clientes){
    foreach($clientes as $cliente){
        if($cliente['id'] == 1){
            return $cliente;
        }
    }
    return null;
}

$id = readline("Digite o ID do cliente: ");
$resultado = buscaCliente($clientes);

if($resultado){
    echo "Cliente encontrado! \n";
    echo "O nome do cliente é: " . $resultado['nome'] . PHP_EOL;
    echo "O email do cliente é:" . $resultado['email'] . PHP_EOL;
    echo "O telefone do cliente é:" . $resultado['telefone'] . PHP_EOL;
}else {
    echo "Cliente não encontrado!";
}