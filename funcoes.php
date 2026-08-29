<?php

// Função que verifica a quantidade disponível no estoque
function verificarEstoque($quantidade)
{
    if ($quantidade <= 2) {

        echo "Estoque baixo.";

    } else {

        echo "Estoque normal.";
    }
}


// Função que soma duas quantidades de ferramentas
function somarFerramentas($quantidade1, $quantidade2)
{
    $total = $quantidade1 + $quantidade2;

    return $total;
}

?>