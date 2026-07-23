<?php

$notas = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

foreach ($notas as $nota) {
    $resultado = $nota > 6 ? "aprovado" : "reprovado"; //condição ? valor_se_verdadeiro : valor_se_falso;
    echo "Esse aluno foi com $resultado com a nota $nota \n";
}


