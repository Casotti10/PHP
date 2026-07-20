<?php

echo "Bem vindo (a) ao Screen match!
";

$nomeFilme = "Top Gun - Maverick";
$anoLancamento = $argv[1] ?? 2022;
$notaFilme = 8.8 + 4 + 8;
$mediaNotas = $notaFilme / 5;
$incluidoNoPlano =  true;
$planoPrime = true;

$incluidoNoPlano = $planoPrime ||$anoLancamento < 2020;

echo "Nome do filme: $nomeFilme\n";
echo "Nota do filme: $notaFilme\n";
echo "Ano de lançamento $anoLancamento\n";

