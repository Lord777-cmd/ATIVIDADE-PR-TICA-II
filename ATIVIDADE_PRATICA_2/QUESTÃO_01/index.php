<?php
$frutas = [];

for ($i = 1; $i <= 5; $i++) {
    echo "Digite o nome da fruta $i: ";
    $entrada = trim(fgets(STDIN));
    $frutas[] = $entrada;
}

sort($frutas);

echo "\nFrutas em ordem alfabética:\n";
foreach ($frutas as $f) {
    echo "- $f\n";
}
?>
