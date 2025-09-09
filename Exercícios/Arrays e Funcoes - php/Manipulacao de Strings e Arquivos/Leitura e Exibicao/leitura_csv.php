<?php

$arquivo = "dados.csv";

if (($handle = fopen($arquivo, "r")) !== false) { //abre o arquivo
    echo "<table border='1'>";

    while (($linha = fgetcsv($handle, 1000, ",")) !== false) { //le cada linha e transforma em um array
        echo "<tr>";
        foreach ($linha as $valor){
            echo "<td>" . htmlspecialchars($valor) . "</td>"; // evita problemas com caracteres especiais no HTML
        }
        echo "</tr>"; //cada linha vira um <tr> e cada valor vira uma <td>
    }

    echo "</table>";

    fclose($handle);
}else {
    echo "Não foi possível abrir o arquivo CSV";
}