<?php

$diretorio = "uploads/";
if(!is_dir($diretorio)){
    mkdir($diretorio, 0755, true);
}

if(isset($_FILES['imagem'])){
    $arquivo = $_FILES['imagem'];
    $nome = $arquivo['name'];
    $tipo = $arquivo['type'];
    $tamanho = $arquivo['size'];
    $tmp = $arquivo['tmp_name'];

    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif'];
    if(!in_array($tipo, $tiposPermitidos)){
        die("Erro: Tipo de arquivos não permitidos.");
    }

    if($tamanho > 2 * 1024 * 1024){
        die("Erro: O arquivo excede 2MB");
    }

    $ext = pathinfo($nome, PATHINFO_EXTENSION);
    $novoNome = uniqid("img_") . "Manipulação de Arquivos e Strings" . $ext;

    if(move_uploaded_file($tmp, $diretorio . $novoNome)){
        echo "Upload feito com sucesso!" . PHP_EOL;
        echo "Arquivo dalvo com o nome: " . $novoNome;
    }else{
        echo "Erro ao mover o arquivo.";
    }
}else{
    echo "Nenhum arquivo enviado";
}
