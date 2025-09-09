<?php

$estoque = [];

function adiNovoProduto(&$estoque){
    $nome = readline("Digite o nome do produto:");
    $quantidade = readline("Digite a quantidade do produto:");
    $preco = readline("Digite o preço do produto: ");

    $estoque[] = [
        "nome"=> $nome,
        "quantidade"=> $quantidade,
        "preco"=> $preco
    ];

    echo "Produto adicionado com sucesso!" . PHP_EOL;
}

function listarProdutos($estoque){
    if (empty($estoque)){
        echo "Estoque vazio. \n\n";
        return;
    }

    echo "Produtos em estoque:";
    foreach ($estoque as $index => $produto){
        echo ($index + 1) . ". " . $produto["nome"] .
        " - Quantidade" . $produto["quantidade"] .
        "- Preço:" . $produto["preco"] . PHP_EOL;
    }
    echo PHP_EOL;
}

function atualizarEstoque(&$estoque){
    $nome = readline("Digite o nome do produto que deseja atualizar:");
    foreach ($estoque as &$produto){
        if(strcasecmp($produto["nome"], $nome) == 0){
            $novaQuantidade = (int)readline("Digite a nova quantidade do produto:");
            $produto["quantidade"] = $novaQuantidade;
            echo "Quantidade do produto atualizado com sucesso!" . PHP_EOL;
            return;
        }
    }
    echo "Produto não encontardo." . PHP_EOL;
}

function removerProduto(&$estoque){
    $nome = readline("Digite o nome do produto que deseja remover:");
    foreach ($estoque as $index => $produto){
        if(strcasecmp($produto["nome"], $nome) == 0){
            array_splice($estoque, $index, 1);
            echo "Produto removido com sucesso!" . PHP_EOL;
            return;
        }
    }
    echo "Produto não encontrado." . PHP_EOL;
}

do {
    echo "=== Controle de Estoque ===" . PHP_EOL;
    echo "1. Adicionar produto\n";
    echo "2. Listar produtos\n";
    echo "3. Atualizar quantidade dos produtos\n";
    echo "4. remover produto\n";
    echo "5. Sair\n";

    $opcao = readline("Escolha uma opção: ");

    switch ($opcao) {
        case 1:
            adiNovoProduto($estoque);
            break;
        case 2:
            listarProdutos($estoque);
            break;
        case 3:
            atualizarEstoque($estoque);
            break;
        case 4:
            removerProduto($estoque);
            break;
        case 5:
            echo "Saindo do sistema...";
        default:
            echo "Opção inválida";
    }

}while ($opcao != 5);