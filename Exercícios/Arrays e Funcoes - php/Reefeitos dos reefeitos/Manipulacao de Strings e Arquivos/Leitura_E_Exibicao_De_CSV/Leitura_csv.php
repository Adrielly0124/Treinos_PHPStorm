<?php

$arquivo = 'dados.csv';

if (($handle = fopen($arquivo, "r")) !== false) {
    echo '<table border="1">';
    while (($linha = fgetcsv($handle, 1000, ",")) !== false){
        echo '<br>';
        foreach ($linha as $valor) {
            echo '<td>' . htmlspecialchars($valor) . '</td>';
        }
        echo '<tr>';
    }

    echo "</table>";

    fclose($handle);
}else {
    echo "Não foi possível abrir o arquivo CSV.";
}