<?php

function somar_v1(): float{
    $resultado = 10 + 10;
    return $resultado;
}

function somar_v2():void{
    $resultado = 10 + 10;
    echo "Soma: {$resultado}";
}

function somar_v3(float $x, float $y): float{
    $resultado = $x + $y;
    return $resultado;
}

/**
 * Processa o pagamento de um pedido.
 *
 * @author João Silva <joao@empresa.com>
 * @since 2.1.0
 * 
 * @param float $valor O montante a ser cobrado.
 * @param string $moeda O código da moeda (ex: "BRL").
 * 
 * @return bool Retorna true em caso de sucesso.
 * @throws PaymentException Se o saldo for insuficiente.
 * 
 * @see PaymentGateway::execute()
 * @todo Implementar suporte para criptomoedas.
 */
function somar_v4($x, $y){
    $valores = [2,2,2,2,2,2,2,];

    $resultado =  array_sum($valores);
    return $resultado;
}


function nomeCompleto($nome, $sobreNome):string{
    return "{$nome} {$sobreNome}";
}

function opcaoDeEmail($nome, $sobrenome):string{
    $nome = trim($nome);
    $sobrenomes = explode(' ',trim($sobrenome));
    // $ultimoSobrenome = $sobrenomes[count($sobrenomes)-1];
    // $ultimoSobrenome = end($sobrenomes);
    $ultimoIndex = array_key_last($sobrenomes);
    $ultimoSobrenome = $sobrenomes[$ultimoIndex];
    return strtolower("{$nome}.{$ultimoSobrenome}@aula.com");
}

function exibirDadosRetangulo($dados){
    echo '<p> A área do retângulo é'.$dados.'</p>';
}
function exibirDadosCubo($dados){
    echo '<p> A área da base do cubo é '.$dados.'</p>';
}



function area($x, $y, $callBack){
    $resultado = $x * $y;
    $callBack($resultado);
}

function impares($acumulador, $valor):float{
    $resultado = ($valor % 2 !== 0)? $acumulador + $valor:$acumulador;
    return $resultado;
}
function pares($acumulador, $valor):float{
    $resultado = ($valor % 2 === 0)? $acumulador + $valor:$acumulador;
    return $resultado;
}
function todos($acumulador, $valor):float{
    return $acumulador + $valor;
}

function somaDosValores($numero, $funcao){
    $total = 0;
    foreach ($numero as $valor) {
        $total = $funcao($total, $valor);
    }
    return $total;
}

