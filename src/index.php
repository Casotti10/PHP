<?php

require __DIR__ . "/modelo/ComAvaliacao.php";
require __DIR__ . "/modelo/Genero.php";
require __DIR__ . "/modelo/Avaliavel.php";
require __DIR__ . "/modelo/Titulo.php";
require __DIR__ . "/modelo/Filme.php";
require __DIR__ . "/modelo/Serie.php";
require __DIR__ . "/modelo/Episodio.php";
require __DIR__ . "/calculos/CalculadoraDeMaratona.php";
require __DIR__ . "/calculos/ConversorNotaEstrela.php";

use ScreenMatch\Modelo\{
    Filme, Episodio, Serie, Genero,
};
use ScreenMatch\calculos\{

}
echo "Bem vindo ao ScreenMatch\n";

$filme = new Filme(
    'Thor - Ragnarok',
    2020,
    Genero::SuperHeroi,
    180
);

$filme -> avalia(10);
$filme -> avalia(6);
$filme -> avalia(7);
$filme -> avalia(10);
$filme -> avalia(10);
$filme -> avalia(10);
$filme -> avalia(10);

var_dump($filme);
echo $filme ->media(). "\n";
echo $filme -> anoLancamento . "\n";

$serie = new Serie (
    "Jujustu Kaizen",
    2024,
    Genero::SuperHeroi,
    3,
    24,
    22 );

$episodio = new Episodio (
    $serie,
    'Piloto',
    1,
    );

$serie ->avalia(10); //chamando metodo abstrato
echo $serie->media() . "\n"; //chamando metodo abstrato

$calculadora = new CalculadoraDeMaratona();
        $calculadora -> inclui($filme);
        $calculadora -> inclui($serie);
        $duracao = $calculadora->duracao();

echo "Para essa maratona, voce precisa de $duracao minutos". "\n";

$conversor = new ConversorNotaEstrela();
    echo $conversor ->converte($serie) . "\n";
    echo $conversor ->converte($filme). "\n";

