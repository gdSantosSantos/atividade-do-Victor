<?php

$num1 = (float) readline("Digite o primeiro número: ");
$num2 = (float) readline("Digite o segundo número: ");

$soma = $num1 + $num2;
$subtracao = $num1 - $num2;
$multiplicacao = $num1 * $num2;
$divisao = $num2 != 0 ? ($num1 / $num2) : "Divisão por zero não é permitida";

echo "Soma: $soma\n";
echo "Subtração: $subtracao\n";
echo "Multiplicação: $multiplicacao\n";
echo "Divisão: $divisao\n";