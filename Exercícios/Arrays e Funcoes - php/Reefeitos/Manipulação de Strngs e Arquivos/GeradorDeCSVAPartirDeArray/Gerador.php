<?php

$clientes = [
    [
        "id" => "1",
        "nome" => "Maria",
        "email" => "maria@gmail.com",
        "telefone" => "(11) 11111-1111"
    ],
    [
        "id" => "2",
        "nome" => "João Vitor Giordano Martinati",
        "email" => "joao@gmail.com",
        "telefone" => "(22) 22222-2222"
    ],
    [
        "id" => "3",
        "nome" => "Clara",
        "email" => "clara@gmail.com",
        "telefone" => "(33) 33333-3333"
    ]
];

$arquivos = 'informacoes.csv';

$fp = fopen($arquivos, 'w');
fputcsv($fp, $clientes);

foreach ($clientes as $cliente) {
    fputcsv($fp, $cliente);
}

fclose($fp);

echo "Arquivo CSV $arquivos gerado com sucesso!";