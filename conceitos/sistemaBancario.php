<?php

$saldo = 1000;
$titularConta = 'Lucas';

echo "*******************\n";
echo "Titular: $titularConta\n";
echo "Saldo: $saldo\n";
echo "*******************\n";

do {
    echo "\n********************\n";
    echo "1. Consultar saldo atual\n";
    echo "2. Sacar valor\n";
    echo "3. Depositat \n";
    echo "4. Sair\n";
    echo "******************** \n";

    $opcao = (int)fgets(STDIN);

    switch ($opcao) {
        case 1:
            echo "\n*******************\n";
            echo "Titular: $titularConta\n";
            echo "Saldo: $saldo\n";
            echo "\n*******************\n";
            break;

        case 2:
            echo "\nQual valor deseja sacar?\n";
            $valorSacar = (float)fgets(STDIN);
            if ($valorSacar > $saldo) {
                echo "\nSaldo insuficiente\n";
            } else {
                echo "Saldo atual: " . $saldo -= $valorSacar;
            }
            break;

        case 3:
            echo "\nQuanto deseja depositar?";
            $valorDepositar = (float)fgets(STDIN);
            $saldo += $valorDepositar;
            echo "\nSaldo atual: $saldo \n";
            break;

        case 4:
            echo "\nObrigado por utilizar nosso sistema bancário!\n";
            break;

        default:
            echo "Opção invalida\n";
            break;
    }
}  while ($opcao != 4);