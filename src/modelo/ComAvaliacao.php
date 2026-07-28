<?php
namespace ScreenMatch\modelo;

trait ComAvaliacao {
    private array $notas = []; // objeto e //encapsulamento -> 🔒 trancado(private), ninguém de fora toca

    //Public/Private//Protected é chamado de Encapsulamento
    public function avalia(float $nota ) : void
    {
        $this -> notas[]= $nota;
    }

    public function media (): float
    {
        $somaNotas = array_sum($this -> notas);
        $qtd_notas = count($this -> notas);
        return $somaNotas / $qtd_notas;
    }
}