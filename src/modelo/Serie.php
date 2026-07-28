<?php

namespace ScreenMatch\modelo;

class Serie extends Titulo //herança
{
    public function __construct (
        $nome,  // sem "public readonly" aqui
        $anoLancamento,     // sem "public readonly" aqui
        Genero $genero,     // sem "public readonly" aqui
        public readonly int $temporadas,
        public readonly int $episodiosPorTemporadas,
        public readonly float $minutosPorEpisodio
    ){
        parent::__construct($nome, $anoLancamento,$genero); //herança (parent)
    }
    #[Override]
    public function duracaoEmMinutos(): int
    {
        return $this->temporadas * $this -> episodiosPorTemporadas * $this->minutosPorEpisodio;
    }
}