<?php
$produtos = [
    ["nome" => "Produto 1", "quantidade" => 0, "preco" => 0],
    ["nome" => "Produto 2", "quantidade" => 0, "preco" => 0],
    ["nome" => "Produto 3", "quantidade" => 0, "preco" => 0],
    ["nome" => "Produto 4", "quantidade" => 0, "preco" => 0],
];

for ($i = 0; $i < 4; $i++) {
    echo "Digite o nome do produto " . ($i + 1) . ": ";
    $produtos[$i]["nome"] = trim(fgets(STDIN));

    echo "Digite a quantidade de " . $produtos[$i]["nome"] . ": ";
    $produtos[$i]["quantidade"] = (int)trim(fgets(STDIN));

    echo "Digite o preço unitário de " . $produtos[$i]["nome"] . ": ";
    $produtos[$i]["preco"] = (float)trim(fgets(STDIN));
}

echo "\nTabela de Produtos:\n";
echo str_pad("Produto", 20) . str_pad("Qtd", 8) . str_pad("Preço", 10) . "Total\n";
echo str_repeat("-", 50) . "\n";

foreach ($produtos as $p) {
    $total = $p["quantidade"] * $p["preco"];
    echo str_pad($p["nome"], 20) . str_pad($p["quantidade"], 8) . 
         str_pad(number_format($p["preco"], 2), 10) . 
         number_format($total, 2) . "\n";
}
?>
