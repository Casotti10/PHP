<?php

require_once __DIR__ . '/../src/funcoes.php';

echo "Bem vindo (a) ao Screen match!
";

$filme = criaFilme(
    nome: "Thor",
    anoLancamento: 2020,
    nota: 7.9,
    genero: "super herói",
);

echo "Filme criado: {$filme->nome} ({$filme->anoLancamento}) - nota {$filme->nota} - {$filme->genero}\n";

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

$notas = [7.5, 8.0, 6.5, 9.0, 10.0];
$qtdeDeNotas = count($notas);
$somaDeNotas = 0;

foreach ($notas as $nota) {
    $somaDeNotas += $nota;
}

echo "Quantidade de notas: {$qtdeDeNotas}\n";
echo "Soma das notas: {$somaDeNotas}\n";

var_dump($filme -> nome);