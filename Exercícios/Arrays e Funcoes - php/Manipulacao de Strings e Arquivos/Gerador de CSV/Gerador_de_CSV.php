<?php

$clientes = [
    ["id" => 1,
        "nome" => "Ana",
        "email" => "ana@email.com",
        "telefone" => "1111-1111"
    ],
    ["id" => 2,
        "nome" => "Maria",
        "email" => "maria@email.com",
        "telefone" => "2222-2222"
    ],
    ["id" => 3,
        "nome" => "Clara",
        "email" => "clara@email.com",
        "telefone" => "3333-3333"
    ]
]; $arquivos = "clientes.csv";

$fp = fopen($arquivos, "w"); //essa variável é um ponteiro para o arquivo

fputcsv($fp, ["id", "nome", "email", "telefone"]); //função que escreve dados em formato CSV

foreach ($clientes as $cliente) {
    fputcsv($fp, $cliente); //para cada cliente, o fputcsv é usado para escrever seus dados em uma nova linha do arquivo
};

fclose($fp); echo "Arquivo CSV '$arquivos' gerado com sucesso!";

