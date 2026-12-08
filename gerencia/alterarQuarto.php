
<?php
//require_once "../sql/verificaAdmin.php";
require_once "../sql/conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'];
    $numero = $_POST['numero'];
    $capacidade =  $_POST['capacidade'];

    $descricao = $_POST['descricao'];
    $valorDiaria =  $_POST['valorDiaria'];
    $status = $_POST['status'];

    if ($id <= 0 || $numero <= 0 || $capacidade <= 0 || $valorDiaria <= 0) {
        echo "Preencha os campos corretamente!";
        exit;
    }

    $sql = "UPDATE quarto SET
            numero = '$numero',
            capacidade = '$capacidade',
            descricao = '$descricao',
            valorDiaria = '$valorDiaria',
            status = '$status'
            WHERE idQuarto = $id";

    $result = $conexao->query($sql);

    if ($result) {
        echo "Quarto alterado com sucesso!";
    } else {
        echo "Erro ao alterar quarto: " . $conexao->error;
    }

    $conexao->close();
    exit;
}

if (!isset($_GET['idQuarto'])) {
    echo "Quarto não informado!";
    exit;
}

$idQuarto =  $_GET['idQuarto'];

$sqlBusca = "SELECT * FROM quarto WHERE idQuarto = $idQuarto";
$resultado = $conexao->query($sqlBusca);

if ($resultado->num_rows == 0) {
    echo "Quarto não encontrado!";
    exit;
}

$linha = $resultado->fetch_assoc();
?>


    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Alterar Quarto</title>
        <link rel="stylesheet" href="../css/admin.css">
        <script>
            function AlterarQuarto() {

        let id = document.getElementById("id").value;
        let numero = document.getElementById("numero").value;
        let capacidade = document.getElementById("capacidade").value;
        let descricao = document.getElementById("descricao").value;
        let valorDiaria = document.getElementById("valorDiaria").value;
        let status = document.getElementById("status").value;

        if (numero === "" || valorDiaria === "") {
            alert("Preencha os campos obrigatórios!");
            return;
        }

        let xmlhttp = new XMLHttpRequest();

        xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

                document.getElementById("msg").textContent = this.responseText;

            } else if (this.readyState == 4) {

                document.getElementById("msg").textContent = "Erro na requisição.";
            }
        };

        xmlhttp.open("POST", "alterarQuarto.php", true);

        xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xmlhttp.send(
            "id=" + encodeURIComponent(id) +
            "&numero=" + encodeURIComponent(numero) +
            "&capacidade=" + encodeURIComponent(capacidade) +
            "&descricao=" + encodeURIComponent(descricao) +
            "&valorDiaria=" + encodeURIComponent(valorDiaria) +
            "&status=" + encodeURIComponent(status)
        );
    }
        </script>
    </head>
    <body>

        <main>
            <h2>Alterar Quarto</h2>

            <form action="alterarQaurto.php" method="POST">
                ID:
                <input type="number" id="id" value="<?php echo $linha['idQuarto']; ?>" readonly>
                <br>

                Número do quarto:
                <input type="number" id="numero" min="1" value="<?php echo $linha['numero']; ?>" required>
                <br>

                Capacidade:
                <select id="capacidade">
                    <option value="4"
                        <?php if ($linha['capacidade'] == 4) echo "selected"; ?>>
                        4 camas - Com banheiro
                    </option>

                    <option value="8"
                        <?php if ($linha['capacidade'] == 8) echo "selected"; ?>>
                        8 camas - Sem banheiro
                    </option>

                    <option value="12"
                        <?php if ($linha['capacidade'] == 12) echo "selected"; ?>>
                        12 camas - Com banheiro
                    </option>
                </select>
                <br>

                Descrição:
                <input type="text" id="descricao" maxlength="255"
                    value="<?php echo htmlspecialchars($linha['descricao']); ?>">
                <br>

                Valor da diária por cama:
                <input type="number" id="valorDiaria" step="0.01" min="0.01"
                    value="<?php echo $linha['valorDiaria']; ?>" required>
                <br>

                Status:
                <select id="status">
                    <option value="Ativo"
                        <?php if ($linha['status'] == "Ativo") echo "selected"; ?>>
                        Ativo
                    </option>

                    <option value="Inativo"
                        <?php if ($linha['status'] == "Inativo") echo "selected"; ?>>
                        Inativo
                    </option>
                </select>
                <br>

                <input type="button" value="Alterar Quarto" onclick="AlterarQuarto()">

            </form>

            <p id="msg"></p>

            <a href="pedeQuarto.html">Voltar</a>
        </main>

    </body>
    </html>
