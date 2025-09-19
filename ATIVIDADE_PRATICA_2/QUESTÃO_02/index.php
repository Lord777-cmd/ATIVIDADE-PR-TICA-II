<?php
$numeros = [];
$pares = [];
$impares = [];

for ($i = 1; $i <= 10; $i++) {
    echo "Digite o número $i: ";
    $num = (int)trim(fgets(STDIN));
    $numeros[] = $num;
}

foreach ($numeros as $n) {
    if ($n % 2 === 0) {
        $pares[] = $n;
    } else {
        $impares[] = $n;
    }
}

echo "\nNúmeros pares:\n";
foreach ($pares as $p) {
    echo "$p ";
}

echo "\n\nNúmeros ímpares:\n";
foreach ($impares as $i) {
    echo "$i ";
}

echo "\n";
?>

