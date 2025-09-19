<?php
$matriz1 = [];
$matriz2 = [];
$resultado = [];

echo "Preenchendo a primeira matriz 3x3:\n";
for ($i = 0; $i < 3; $i++) {
    $linha = [];
    for ($j = 0; $j < 3; $j++) {
        echo "Digite o valor para posição [$i][$j]: ";
        $linha[] = (int)trim(fgets(STDIN));
    }
    $matriz1[] = $linha;
}

echo "\nPreenchendo a segunda matriz 3x3:\n";
for ($i = 0; $i < 3; $i++) {
    $linha = [];
    for ($j = 0; $j < 3; $j++) {
        echo "Digite o valor para posição [$i][$j]: ";
        $linha[] = (int)trim(fgets(STDIN));
    }
    $matriz2[] = $linha;
}

// Somando as matrizes
for ($i = 0; $i < 3; $i++) {
    $linha = [];
    for ($j = 0; $j < 3; $j++) {
        $linha[] = $matriz1[$i][$j] + $matriz2[$i][$j];
    }
    $resultado[] = $linha;
}

// Exibindo a matriz resultante
echo "\nMatriz resultante da soma:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $resultado[$i][$j] . "\t";
    }
    echo "\n";
}
?>
