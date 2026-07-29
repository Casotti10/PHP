<?php

require 'autoload.php';

use ScreenMatch\calculos\ConversorNotaEstrela;
use ScreenMatch\modelo\{Serie, Genero, Episodio};



$serie = new Serie('Nome da serie', 2024, Genero::Drama, 3, 24, 22);
$episodio = new Episodio($serie, 'Piloto', 1);
$episodio -> avalia(0);

$conversor = new ConversorNotaEstrela() ;
echo $conversor ->converte($episodio);