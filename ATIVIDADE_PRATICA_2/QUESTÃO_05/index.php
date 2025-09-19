<?php
function celsiusParaFahrenheit($c) {
    return ($c * 9 / 5) + 32;
}

function fahrenheitParaCelsius($f) {
    return ($f - 32) * 5 / 9;
}

echo "Digite a temperatura: ";
$temperatura = (float)trim(fgets(STDIN));

echo "Escolha a escala de conversão (C para Celsius, F para Fahrenheit): ";
$escala = strtoupper(trim(fgets(STDIN)));

if ($escala === "F") {
    $resultado = celsiusParaFahrenheit($temperatura);
    echo "$temperatura °C = " . number_format($resultado, 2) . " °F\n";
} elseif ($escala === "C") {
    $resultado = fahrenheitParaCelsius($temperatura);
    echo "$temperatura °F = " . number_format($resultado, 2) . " °C\n";
} else {
    echo "Escala inválida. Use 'C' ou 'F'.\n";
}
?>
