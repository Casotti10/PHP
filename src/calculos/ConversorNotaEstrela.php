<?php
namespace ScreenMatch\calculos;

use DivisionByZeroError;
use ScreenMatch\modelo\Avaliavel ;

class ConversorNotaEstrela
{
    public function converte(Avaliavel $avaliavel): float
    {
        try {
        $nota = $avaliavel-> media();
            return round($nota) /2;
        }catch(DivisionByZeroError) {
            return 0;
        }
    }
}

