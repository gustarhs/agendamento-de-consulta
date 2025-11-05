<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["nome"];
    $telefone = $_POST["telefone"];
    $aparelho = $_POST["aparelho"];
    $data = $_POST["data"];
    $descricao = $_POST["descricao"];
} else {
    echo "<p>Nenhum dado recebido. Por favor, volte e preencha o formulário.</p>";
    echo "<a href='agendamento.php'>Voltar</a>";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumo do Agendamento</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="resumo">
        <h2>Resumo do Agendamento</h2>

        <p><strong>Nome do cliente:</strong> <?= $nome ?></p>
        <p><strong>Telefone:</strong> <?= $telefone ?></p>
        <p><strong>Tipo de aparelho:</strong> <?= $aparelho ?></p>
        <p><strong>Data preferida:</strong> <?= $data ?></p>
        <p><strong>Descrição do problema:</strong> <?= $descricao ?></p>

        <a href="agendamento.php" class="botao-voltar">Fazer novo agendamento</a>
    </div>
</body>
</html>
