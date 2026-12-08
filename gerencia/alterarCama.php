<?php
//require_once "../sql/verificaAdmin.php";
require_once "../sql/conexao.php";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id =  $_POST['id'];
    $idQuarto =  $_POST['idQuarto'];
    $numero =  $_POST['numero'];

    $tipo =$_POST['tipo'];
    $caracteristicas =$_POST['caracteristicas'];
    $status =$_POST['status'];

    if ($id <= 0 || $idQuarto <= 0 || $numero <= 0) {
        echo "Preencha os campos corretamente!";
        exit;
    }

    $sql = "UPDATE cama SET
            numero = '$numero',
            tipo = '$tipo',
            caracteristicas = '$caracteristicas',
            status = '$status'
            WHERE idCama = $id
            AND idQuarto = $idQuarto";
            
    $result = $conexao->query($sql);

    if ($result) {
    echo "Cama alterada com sucesso!";
    } else {
    echo "Erro ao alterar cama: " . $conexao->error;
    }

    $conexao->close();
    
}



if (!isset($_GET['idCama'])) {
    echo "Cama não informada!";
    exit;
}

$idCama = $_GET['idCama'];

$sqlBusca = "SELECT * FROM cama WHERE idCama = $idCama";
$resultado = $conexao->query($sqlBusca);

if ($resultado->num_rows == 0) {
    echo "Cama não encontrada!";
    exit;
}

$linha = $resultado->fetch_assoc();


?>


    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Alterar Cama</title>
        <link rel="stylesheet" href="../css/admin.css">

        <script>


        function AlterarCama() {

        let id = document.getElementById("id").value;
        let idQuarto = document.getElementById("idQuarto").value;
        let numero = document.getElementById("numero").value;
        let tipo = document.getElementById("tipo").value;
        let caracteristicas = document.getElementById("caracteristicas").value;
        let status = document.getElementById("status").value;


        if (numero === "" || tipo === "") {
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

        xmlhttp.open("POST", "alterarCama.php", true);

        xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xmlhttp.send(
            "id=" + encodeURIComponent(id) +
            "&idQuarto=" + encodeURIComponent(idQuarto) +
            "&numero=" + encodeURIComponent(numero) +
            "&tipo=" + encodeURIComponent(tipo) +
            "&caracteristicas=" + encodeURIComponent(caracteristicas) +
            "&status=" + encodeURIComponent(status)
        );
    }

        </script>
    </head>
    <body>
    
        <main>
            <h2>Alterar Cama</h2>

            <form action="" method="POST">

                ID da cama:
                <input type="number" id="id" value="<?php echo $linha['idCama']; ?>" readonly>
                <br>

                ID do quarto:
                <input type="number" id="idQuarto" value="<?php echo $linha['idQuarto']; ?>" readonly>
                <br>

                Número da cama:
                <input type="number" id="numero" min="1" value="<?php echo $linha['numero']; ?>" required>
                <br>

                Tipo:
                <select id="tipo">
                    <option value="Individual"
                        <?php if ($linha['tipo'] == "Individual") echo "selected"; ?>>
                        Individual
                    </option>

                    <option value="Beliche superior"
                        <?php if ($linha['tipo'] == "Beliche superior") echo "selected"; ?>>
                        Beliche superior
                    </option>

                    <option value="Beliche inferior"
                        <?php if ($linha['tipo'] == "Beliche inferior") echo "selected"; ?>>
                        Beliche inferior
                    </option>
                </select>
                <br>

                Características:
                <input type="text" id="caracteristicas" maxlength="255"
                    value="<?php echo htmlspecialchars($linha['caracteristicas']); ?>">
                <br>

                Status:
                <select id="status">
                    <option value="Ativa"
                        <?php if ($linha['status'] == "Ativa") echo "selected"; ?>>
                        Ativa
                    </option>

                    <option value="Inativa"
                        <?php if ($linha['status'] == "Inativa") echo "selected"; ?>>
                        Inativa
                    </option>
                </select>
                <br>

                <input type="button" value="Alterar Cama" onclick="AlterarCama()">

            </form>

            <p id="msg"></p>

            <a href="pedeCama.php">Voltar</a>
        </main>

    </body>
    </html>
