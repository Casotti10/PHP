<?php

$numero = [1, 2, 2, 3, 4, 4, 5];
$resultado = [];

foreach ($numero as $valor) {
    if (!in_array($valor, $resultado)) {
        $resultado[] = $valor;
    }
}

echo "Array sem duplicidade: $resultado";
print_r($resultado);

