<?php

namespace ScreenMatch\modelo;

abstract class Titulo implements Avaliavel {

    use ComAvaliacao;
    ///Constructor promotion (PHP 8): declara e atribui de uma vez(porta de entrada)
    //readonly impede que o valor do atributo seja alterado depois de ser inicializado
    public function __construct (
        public readonly string $nome,
        public readonly int $anoLancamento,
        public readonly Genero $genero,
    ){
    }
    //Classe abstrata -> so criamos a classe e as filhas adicionam os metodos(molde)
    abstract public function duracaoEmMinutos();
}


