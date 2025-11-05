<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamento de Conserto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2 class="titulo">Agendamento de Conserto</h2>

    <form action="resumo.php" method="post" class="formulario">
        <label for="nome">Nome do cliente:</label>
        <input type="text" name="nome" id="nome" required>

        <label>Telefone para contato:</label>
        <input type="tel" name="telefone" id="telefone" required>

        <label>Tipo de aparelho:</label>
        <select name="aparelho" id="aparelho" required>
            <option value="Geladeira">Geladeira</option>
            <option value="Micro-ondas">Micro-ondas</option>
            <option value="Máquina de lavar">Máquina de lavar</option>
            <option value="Fogão">Fogão</option>
        </select>

        <label for="data">Data preferida para atendimento:</label>
        <input type="date" name="data" id="data" required>

        <label>Descrição do problema:</label>
        <textarea name="descricao" id="descricao" rows="4" required></textarea>

        <button type="submit">Enviar Agendamento</button>
    </form>
</body>
</html>
