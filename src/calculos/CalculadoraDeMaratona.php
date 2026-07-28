<?php

namespace ScreenMatch\calculos;

use ScreenMatch\modelo\Titulo;

class CalculadoraDeMaratona {

    private int $duracaoMaratona = 0;
    public function inclui(Titulo $titulo): void
    {
        $this->duracaoMaratona += $titulo -> duracaoEmMinutos();
    }
    public function duracao(): int
    {
        return $this -> duracaoMaratona;
    }
}

