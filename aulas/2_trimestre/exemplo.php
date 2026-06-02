<?php

class conta
{
    public $saldo = 0;
    public $titular;

    function depositar(float $valor): bool
    {
        {
            $this->saldo += $valor;
            echo 'Depósito de R$ ' . number_format($valor, 2, ',', '.') . " realizado com sucesso. \n";
            return true;
        }
    }

    public function sacar(float $valor): bool
    {
        {
            if ($valor < 0) {
                echo "Erro o valor do saque deve ser positivo \n";
                return false;
            }
            if ($this->saldo < $valor) {
                echo "Erro saldo insufuciente \n";
                return false;
            }

            $this->saldo -= $valor;
            echo 'Saque de R$ ' . number_format($valor, 2, ',', '.') . "realizado com sucesso \n";
            return true;
        }
    }

    public function verSaldo(): float
    {
        echo 'Saldo atual';
        return $this->saldo;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}

// Exemplo de uso
$conta = new Conta();
$conta->depositar(500);
$conta->sacar(100);
$conta->verSaldo();

echo "\n Teste de validação \n";
$conta->sacar(1000);
$conta->depositar(-50);
echo 'Saldo final confirmado: R$' . number_format($conta->getSaldo(), 2, ',', '.') . '\n';

?>