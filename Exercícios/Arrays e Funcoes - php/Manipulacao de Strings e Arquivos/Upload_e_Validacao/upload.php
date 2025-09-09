<?php

$diretorio = "uploads/"; //Define a pasta de destino onde as imagens enviadas serão armazenadas
if (!is_dir($diretorio)) {
    mkdir($diretorio, 0755, true); // cria o diretório se não existir (0755 - permissões da pasta (dono pode ler/escrever/executar, outros apenas ler/executar).
}

if (isset($_FILES['imagem'])) { // Verifica se um arquivo foi enviado
    $arquivo = $_FILES['imagem']; // Verifica se um arquivo foi enviado
    $nome = $arquivo['name']; //nome original do arquivo
    $tipo = $arquivo['type']; //tipo MIME
    $tamanho = $arquivo['size'];// tamanho do arquivo em bytes
    $tmp = $arquivo['tmp_name']; //caminho do arquivo temporário que o PHP cria antes de mover para o destino final


    // Verifica tipo de imagem permitido
    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($tipo, $tiposPermitidos)) { //in_array - verifica se o arquivo enviado é realmente um dos tipos aceitos
        die("Erro: Tipo de arquivo não permitido."); //Se não for, o script é encerrado com die()
    }

    // Limita o tamanho a 2MB
    if ($tamanho > 2 * 1024 * 1024) { //2 * 1024 * 1024 = 2.097.152 bytes = 2MB.
        die("Erro: O arquivo excede 2MB.");
    }

    $ext = pathinfo($nome, PATHINFO_EXTENSION); //extrai a extensão do arquivo
    $novoNome = uniqid("img_") . "Manipulacao de Strings e Arquivos" . $ext; //cria um nome único baseado no timestamp do servidor

    // Move o arquivo para o diretório final
    if (move_uploaded_file($tmp, $diretorio . $novoNome)) { //move_uploaded_file - pega o arquivo temporário ($tmp) e move para a pasta uploads/, com o nome único $novoNome.
        echo "Upload realizado com sucesso!<br>";
        echo "Arquivo salvo como: " . $novoNome;
    } else {
        echo "Erro ao mover o arquivo.";
    }
} else {
    echo "Nenhum arquivo enviado.";
}
