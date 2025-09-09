<?php

$estoque = [];

function adicionarProduto(&$estoque){
    $nome = readline("Nome do Produto: ");
    $quantidade = (int)readline("Quantidade: ");
    $preco = (float)readline ("Preco: ");

    $estoque[] = [
        "nome" => $nome,
        "quantidade" => $quantidade,
        "preco" => $preco,
    ];

    echo "Produto adicionado com sucesso!\n";
}

function listarProdutos(){
    if (empty($estoque)){
        echo "Estoque vazio!\n";
        return;
    }

    echo "Produtos encontrados em estoque:\n";
    foreach ($estoque as $index => $produto){
        echo ($index + 1) . ". " . $produto["nome"] . PHP_EOL .
            "- Quantidade: " . $produto["quantidade"] . PHP_EOL .
            "- Preço: R$" . $produto["preco"] . PHP_EOL;
    }
    echo PHP_EOL;
}

function atualizarEstoque(&$estoque){
    $nome = readline("Nome do Produto que deseja atualizar: ");
    foreach ($estoque as &$produto){
        if(strcasecmp($produto["nome"], $nome) == 0){
            $novaQunatidade = (int)readline("Digite a nova quantidade do produto: ");
            $produto["quantidade"] = $novaQunatidade;
            echo "Quantidade atualizado com sucesso!\n";
            return;
        }
    }
    echo "Produto não encontrado!\n";
}

function removerProduto(&$estoque){
    $nome = readline("Nome do Produto que deseja remover: ");
    foreach ($estoque as &$produto){
        if(strcasecmp($produto["nome"], $nome) == 0){
            array_splice($estoque, $produto["quantidade"], 1);
            echo "produto removido com sucesso!\n";
            return;
        }
    }
    echo "Produto não encontrado!\n";
}

do{
    echo "=== Controle de Estoque ===\n";
    echo "1. Adicionar novo Produto.\n";
    echo "2. Listar produtos.\n";
    echo "3. Atualizar estoque.\n";
    echo "4. Remover produto.\n";
    echo "6. Sair";

    $menu = readline("Escolha uma opção do MENU: ");

    switch ($opcao){
        case 1:
            adicionarProduto($estoque);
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
            echo "Saindo do sistema...\n";
        default:
            echo "Opção inválida.\n";
    }

}while($menu != 5);