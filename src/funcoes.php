<?php

require_once __DIR__ . '/modelo/Filme.php';

function  criaFilme (string $nome, int $anoLancamento, float $nota, string $genero): Filme
{
    $filme = new Filme();
    $filme -> nome = $nome;
    $filme -> anoLancamento = $anoLancamento;
    $filme -> genero = $genero;
    $filme -> nota = $nota ;

    return $filme;
}

function criaCarro (string $nome, string $modelo, int $ano): Carro
{
    $carro = new Carro ();
    $carro -> nome= $nome ;
    $carro -> modelo = $modelo ;
    $carro -> ano = $ano ;

    return $carro  ;
}