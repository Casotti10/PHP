<?php

$meuNome = "Lucas";

$nota1 = 10;
$nota2 =+ 5;
$nota3 =+ 7;
$mediaNotas = $nota3 / 3;

$metros = 5;
$centimento = $metros * 100;

$ano = 2024;
if (($ano % 4 == 0 && $ano % 100 != 0) || $ano % 400 == 0) {
    echo "$ano é bissexto.\n";
} else {
    echo "$ano não é bissexto.\n";
}

$tempCelcius = 30.5;
$tempFahrenheit = $tempCelcius *1.8 + 32;

echo "Nome: $meuNome\n";
echo "Metro pra centímentro: $centimento\n";
echo "Celcius para fahrenheit $tempFahrenheit\n";


