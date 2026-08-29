<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Resultado do Cadastro</title>
</head>

<body>

    <h1>Resultado do Cadastro</h1>

    <?php

    // Carrega o arquivo onde estão as funções
    include_once "funcoes.php";


    // ==========================================
    // RECEBE OS DADOS DO FORMULÁRIO VIA $_POST
    // ==========================================

    $ferramenta = $_POST["ferramenta"];
    $quantidade = $_POST["quantidade"];


    // ==========================================
    // MOSTRA OS DADOS CADASTRADOS
    // ==========================================

    echo "Ferramenta: " . $ferramenta . "<br>";
    echo "Quantidade: " . $quantidade . "<br>";


    // ==========================================
    // VERIFICA O ESTOQUE
    // ==========================================

    verificarEstoque($quantidade);


    // ==========================================
    // LISTA DE FERRAMENTAS PARA "o For e o while"
    // ==========================================

    $ferramentas = [
        "Furadeira",
        "Parafusadeira",
        "Lixadeira",
        "Serra Elétrica"
    ];

 $ferramentas2 = [
        "Alicate",
        "Martelo",
        "Chave de Fenda",
        "Prensa Cabo"
    ];
    

    // ==========================================
    // ESTRUTURA DE REPETIÇÃO FOR
    // ==========================================

    echo "<h3>Lista de Ferramentas usando FOR:</h3>";

    for ($i = 0; $i < 4; $i++) {

        echo $ferramentas[$i] . "<br>";
    }


    // ==========================================
    // ESTRUTURA DE REPETIÇÃO WHILE
    // ==========================================

    echo "<h3>Lista de Ferramentas usando WHILE:</h3>";

    $i = 0;

    while ($i < 4) {

        echo $ferramentas2[$i] . "<br>";

        $i++;
    }


    // ==========================================
// ESTRUTURA DE REPETIÇÃO DO...WHILE
// CALCULA A NECESSIDADE DE REPOSIÇÃO
// ==========================================

echo "<h3>Reposição do estoque:</h3>";

// Define a quantidade mínima desejada
$estoqueMinimo = 5;

// Guarda a quantidade atual
$estoqueAtual = $quantidade;

// Contador de unidades que precisam ser repostas
$reposicao = 0;

// Verifica se é necessário repor o estoque
if ($estoqueAtual < $estoqueMinimo) {

    do {

        // Acrescenta uma unidade ao estoque temporariamente
        $estoqueAtual++;

        // Conta uma unidade para reposição
        $reposicao++;

    } while ($estoqueAtual < $estoqueMinimo);

    // Mostra apenas o resultado final
    echo "Estoque mínimo: " . $estoqueMinimo . "<br>";
    echo "Quantidade atual: " . $quantidade . "<br>";
    echo "Necessário repor: " . $reposicao . " unidade(s).";

} else {

    echo "Estoque suficiente. Não é necessária reposição.";
}
    // ==========================================
    // FUNÇÃO DE SOMA
    // ==========================================

    //$quantidadeFuradeira = 5;
    //$quantidadeLixadeira = 1;

    //$total = somarFerramentas(
        //$quantidadeFuradeira,
        //$quantidadeLixadeira/
    //);

    //echo "<h3>Total de ferramentas:</h3>";

    //echo "Furadeiras: " . $quantidadeFuradeira . "<br>";
    //echo "Lixadeiras: " . $quantidadeLixadeira . "<br>";
    //echo "Total: " . $total;

    ?>

</body>

</html>