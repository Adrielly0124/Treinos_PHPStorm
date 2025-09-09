<?php

$arquivo = 'dados.csv';

if (($handle = fopen($arquivo, 'r')) !== FALSE) {
    echo "<table border ='1'>";

    while(($linha = fgetcsv($handle, 1000, ',')) !== FALSE) {
        echo "<tr>";
        foreach ($linha as $valor) {
            echo "<td>" . htmlspecialchars($valor) . "</td>";
        }
        echo "</tr>";
    }
    echo "</tr>";

    fclose($handle);
}else {
    echo "Não foi possível abrir o arquivo CSV";
}