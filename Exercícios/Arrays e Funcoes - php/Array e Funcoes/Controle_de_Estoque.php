<?php
$estoque = [];

function adicionarProduto(&$estoque) {
    $nome = readline("Digite o nome do produto: ");
    $quantidade = (int)readline("Digite a quantidade: ");
    $preco = (float)readline("Digite o preço: ");

    $estoque[] = [
        "nome" => $nome,
        "quantidade" => $quantidade,
        "preco" => $preco
    ];

    echo "Produto adicionado com sucesso!\n\n";
}

function listarProdutos($estoque) {
    if (empty($estoque)) {
        echo "Estoque vazio.\n\n";
        return;
    }

    echo "Produtos em estoque:\n";
    foreach ($estoque as $index => $produto) {
        echo ($index + 1) . ". " . $produto["nome"] .
            " - Quantidade: " . $produto["quantidade"] .
            " - Preço: R$" . $produto["preco"] . "\n";
    }
    echo "\n";
}

function atualizarQuantidade(&$estoque) {
    $nome = readline("Digite o nome do produto para atualizar: ");
    foreach ($estoque as &$produto) {
        if (strcasecmp($produto["nome"], $nome) == 0) {
            $novaQuantidade = (int)readline("Digite a nova quantidade: ");
            $produto["quantidade"] = $novaQuantidade;
            echo "Quantidade atualizada com sucesso!\n\n";
            return;
        }
    }
    echo "Produto não encontrado.\n\n";
}

function removerProduto(&$estoque) {
    $nome = readline("Digite o nome do produto para remover: ");
    foreach ($estoque as $index => $produto) {
        if (strcasecmp($produto["nome"], $nome) == 0) {
            array_splice($estoque, $index, 1);
            echo "Produto removido com sucesso!\n\n";
            return;
        }
    }
    echo "Produto não encontrado.\n\n";
}

do {
    echo "=== Controle de Estoque ===\n";
    echo "1. Adicionar produto\n";
    echo "2. Listar produtos\n";
    echo "3. Atualizar quantidade\n";
    echo "4. Remover produto\n";
    echo "5. Sair\n";

    $opcao = (int)readline("Escolha uma opção: ");

    switch ($opcao) {
        case 1:
            adicionarProduto($estoque);
            break;
        case 2:
            listarProdutos($estoque);
            break;
        case 3:
            atualizarQuantidade($estoque);
            break;
        case 4:
            removerProduto($estoque);
            break;
        case 5:
            echo "Saindo do sistema...\n";
            break;
        default:
            echo "Opção inválida!\n\n";
    }

} while ($opcao != 5);
