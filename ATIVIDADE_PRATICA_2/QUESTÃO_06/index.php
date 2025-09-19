<?php
function areaQuadrado($lado) {
    return $lado * $lado;
}

function areaRetangulo($base, $altura) {
    return $base * $altura;
}

function areaCirculo($raio) {
    return pi() * $raio * $raio;
}

echo "Escolha a figura geométrica (Q = Quadrado, R = Retângulo, C = Círculo): ";
$figura = strtoupper(trim(fgets(STDIN)));

switch ($figura) {
    case "Q":
        echo "Digite o lado do quadrado: ";
        $lado = (float)trim(fgets(STDIN));
        echo "Área do quadrado: " . number_format(areaQuadrado($lado), 2) . "\n";
        break;
    case "R":
        echo "Digite a base do retângulo: ";
        $base = (float)trim(fgets(STDIN));
        echo "Digite a altura do retângulo: ";
        $altura = (float)trim(fgets(STDIN));
        echo "Área do retângulo: " . number_format(areaRetangulo($base, $altura), 2) . "\n";
        break;
    case "C":
        echo "Digite o raio do círculo: ";
        $raio = (float)trim(fgets(STDIN));
        echo "Área do círculo: " . number_format(areaCirculo($raio), 2) . "\n";
        break;
    default:
        echo "Opção inválida. Use Q, R ou C.\n";
}
?>
