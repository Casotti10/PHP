<?php
namespace ScreenMatch\modelo;

class Filme extends Titulo
{
   public function __construct (
       $nome,   // sem "public readonly" aqui
       $anoLancamento,  // sem "public readonly" aqui
       Genero $genero,     // sem "public readonly" aqui
       public readonly int $duracaoEmMinutos,
   ){
       parent::__construct($nome, $anoLancamento,$genero); //herança (parent)
   }

    #[Override]
   public function duracaoEmMinutos(): int
   {
       return $this->duracaoEmMinutos;
   }
}
