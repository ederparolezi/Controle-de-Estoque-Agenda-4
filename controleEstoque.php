<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Controle de Estoque</title>
</head>

<body>

    <h1>Controle de Estoque de Ferramentas Elétricas Agenda 4</h1>

    <!--
        O formulário envia os dados para o arquivo
        controleEstoqueAction.php utilizando o método POST
    -->
    <form method="post" action="controleEstoqueAction.php">

        <!-- Campo para digitar o nome da ferramenta -->
        <label>Ferramenta:</label>
        <input type="text" name="ferramenta">
        <br><br>

        <!-- Campo para informar a quantidade em estoque -->
        <label>Quantidade:</label>
        <input type="number" name="quantidade">
        <br><br>

        <!-- Envia os dados para o arquivo PHP -->
        <input type="submit" value="Cadastrar">

    </form>

</body>

</html>