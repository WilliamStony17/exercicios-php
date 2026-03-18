<?php

// ETAPA 1 - BOAS-VINDAS

echo "Digite seu nome: ";
$nome = trim(fgets(STDIN));

echo "\nOlá, $nome! Seja bem-vindo(a)!\n\n";

// ETAPA 2 - OPERAÇÕES

echo "===== OPERAÇÕES =====\n";

echo "Digite o primeiro número: ";
$n1 = (float) trim(fgets(STDIN));

echo "Digite o segundo número: ";
$n2 = (float) trim(fgets(STDIN));

echo "\nResultados:\n";
echo "Soma: " . ($n1 + $n2) . "\n";
echo "Subtração: " . ($n1 - $n2) . "\n";
echo "Multiplicação: " . ($n1 * $n2) . "\n";

if ($n2 != 0) {
    echo "Divisão: " . ($n1 / $n2) . "\n";
} else {
    echo "Divisão: impossível (divisão por zero)\n";
}

echo "\n";


// ETAPA 3 - VERIFICAR NÚMERO

echo "===== VERIFICAR NÚMERO =====\n";

echo "Digite um número inteiro: ";
$num = (int) trim(fgets(STDIN));

if ($num > 0) echo "Positivo\n";
elseif ($num < 0) echo "Negativo\n";
else echo "Zero\n";

if ($num % 2 == 0) echo "Par\n";
else echo "Ímpar\n";

echo "\n";

// ETAPA 4 - TABUADA

echo "===== TABUADA =====\n";

echo "Digite um número: ";
$tab = (int) trim(fgets(STDIN));

echo "Até qual número deseja calcular? ";
$limite = (int) trim(fgets(STDIN));

for ($i = 1; $i <= $limite; $i++) {
    echo "$tab x $i = " . ($tab * $i) . "\n";
}

echo "\n";

// ETAPA 5 - ESTATÍSTICAS

echo "===== ESTATÍSTICAS =====\n";

$nums = [];

for ($i = 1; $i <= 5; $i++) {
    echo "Digite o número $i: ";
    $nums[] = (int) trim(fgets(STDIN));
}

sort($nums);

$maior = max($nums);
$menor = min($nums);
$media = array_sum($nums) / 5;
$mediana = $nums[2];

echo "\nResultados:\n";
echo "Maior número: $maior\n";
echo "Menor número: $menor\n";
echo "Média: $media\n";
echo "Mediana: $mediana\n";

?>
