<?php

$cliente = [
    [
        "id" => 1,
        "nome" => "Maria",
        "email" => "maria@gmail.com",
        "telefone" => "(19)9876664-82"
    ],
    [
        "id" => 2,
        "nome" => "João",
        "email" => "joao@gmail.com",
        "telefone" => "(19)9833678-40",
    ],
    [
        "id" => 3,
        "nome" => "Gabrielly",
        "email" => "gaby@gmail.com",
        "telefone" => "(19)9885910-32",
    ]
];

function buscarCliente($cliente) {
    foreach ($cliente as $cliente) {
        if ($cliente["id"] == 1) {
            return $cliente;
        }
    }
    return null;
}

$id = readline ("Digite o ID do cliente desejado:");
$resultado = buscarCliente($cliente);

if ($resultado) {
    echo "Cliente encontrado\n";
    echo "Nome do cliente: " . $resultado["nome"] . "\n";
    echo "Email do cliente: " . $resultado["email"] . "\n";
    echo "Telefone do cliente: " . $resultado["telefone"] . "\n";
} else {
    echo "Cliente não encontrado\n";
}