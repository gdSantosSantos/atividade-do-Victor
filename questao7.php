<?php

$valorUnitario = (float) readline("Digite o valor unitário do produto: ");
$quantidade = (int) readline("Digite a quantidade adquirida: ");

$valorTotal = $valorUnitario * $quantidade;

echo "Valor total da compra: R$ " . number_format($valorTotal, 2, ',', '.') . "\n";