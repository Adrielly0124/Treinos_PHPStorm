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
function aprovados($notas,$mediaAprovacao = 7){
    $aprovados = 0;
    $reprovados = 0;
    foreach($notas as $nota){
        if ($nota > $mediaAprovacao){
            $aprovados++;
        }else{
            $reprovados++;
        }
    }
    return ["aprovados"=>$aprovados,"reprovados"=>$reprovados];
}
$notas = [];
$totalAlunos = readline("Quantos alunos há na turma? ");

for ($i = 1; $i <= $totalAlunos; $i++) {
    $nota = readline("Digite a $i nota: ");
    $notas[] = $nota;
}

echo "Na turma há: " . $totalAlunos . " alunos \n";
echo "As notas da turma são:" . implode(",", $notas) . "\n";
echo "A média da turma é:" .  media($notas). "\n";
echo "A maior nota da turma é:". maiorNota($notas). "\n";
echo "A menor nota da turma é:". menorNota($notas). "\n";

$resultados = aprovados($notas);

echo "Aprovados: " . $resultados["aprovados"] . "\n";
echo "Reprovados: " . $resultados["reprovados"] . "\n";