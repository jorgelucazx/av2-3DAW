
<?php

require_once "../sql/conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['idCama'])) {

    $idCama = (int) $_POST['idCama'];

    $sql = "DELETE FROM cama WHERE idCama = $idCama";

    if (mysqli_query($conexao, $sql)) {

        if (mysqli_affected_rows($conexao) > 0) {
            echo "Cama excluída com sucesso!";
        } else {
            echo "Cama não encontrada!";
        }

    } else {
        echo "Erro ao excluir cama: " . mysqli_error($conexao);
    }

    mysqli_close($conexao);

} else {
    echo "ID da cama não informado!";
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Excluir Cama</title>
    <link rel="stylesheet" href="../css/admin.css">
    <script>

function ExcluirCama() {

    let idCama = document.getElementById("id").value;

    if (idCama == "") {
        alert("Digite o ID da cama!");
        return;
    }

    if (!confirm("Deseja realmente excluir esta cama?")) {
        return;
    }

    let xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function() {

        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("msg").innerHTML = this.responseText;
        }
        else if (this.readyState < 4) {
            console.log("Resposta: " + this.readyState);
        }
        else {
            console.log("Requisição falhou: " + this.status);
        }
    };

    xmlhttp.open("POST", "excluirCama.php");

    xmlhttp.setRequestHeader(
        "Content-type",
        "application/x-www-form-urlencoded"
    );

    xmlhttp.send("idCama=" + encodeURIComponent(idCama));
}

    </script>
</head>
<body>
  

    <main>
        <h2>Excluir Cama</h2>

        <form action="" method="POST">
            Digite o ID da cama: <input type="number" id="id" min="1" required>
            <br>

            <input type="button" value="Excluir Cama" onclick="ExcluirCama()">
        </form>

        <p id="msg"></p>

        <a href="listarCama.php">Consultar camas</a>
        <br>
        <a href="gerenciarCamas.php">Voltar</a>
    </main>

</body>
</html>