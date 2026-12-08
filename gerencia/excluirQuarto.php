

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Excluir Quarto</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    

    <main>
        <h2>Excluir Quarto</h2>

        <form action="" method="POST">
            Digite o ID do quarto: <input type="number" id="id" min="1" required>
            <br>

            <input type="button" value="Excluir Quarto" onclick="ExcluirQuarto()">
        </form>

        <p id="msg"></p>

        <a href="listarQuarto.php">Consultar quartos</a>
        <br>
        <a href="gerenciarQuartos.php">Voltar</a>
    </main>

</body>
</html>