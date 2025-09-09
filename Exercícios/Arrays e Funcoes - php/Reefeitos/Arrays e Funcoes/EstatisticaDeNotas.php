<?php

function media($notas){
    $soma = array_sum($notas);
    $media = $soma / count($notas);
    return $media;
}

function maiorNota($notas){
    return max($notas);
}

function menorNota($notas){
    return min($notas);
}

function aprovacao($notas, $mediaAprovacao = 7){
    $aprovados = 0;
    $reprovados = 0;
    foreach ($notas as $nota){
        IF ($nota >= $mediaAprovacao){
            $aprovados++;
        }else {
            $reprovados++;
        }
    }
    return ["aprovados" => $aprovados, "reprovados" => $reprovados];
}

$notas = [];
$quantalunos = readline("Quantos alunos há na sala? ");

for ($i = 1; $i <= $quantalunos; $i++){
    $nota = readline("Digite a $i nota:");
    $notas[] = $nota;
}

echo "Na turma há $quantalunos alunos \n";
echo "As notas da turma são: " . implode("-", $notas) . PHP_EOL;
echo "A média da turma é: " . media($notas) . PHP_EOL;
echo "A maior nota da turma é: " . maiorNota($notas) . PHP_EOL;
echo "A menor nota da turma é: " . menorNota($nota) . PHP_EOL;

$resultado = aprovacao($notas);

echo "Aprovados: " . $resultado["aprovados"] . PHP_EOL;
echo "Reprovados: " . $resultado["reprovados"] . PHP_EOL;



