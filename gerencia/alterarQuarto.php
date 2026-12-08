
<?php
//require_once "../sql/verificaAdmin.php";
require_once "../sql/conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = (int) $_POST['id'];
    $numero = (int) $_POST['numero'];
    $capacidade = (int) $_POST['capacidade'];

    $descricao = $conexao->real_escape_string($_POST['descricao']);
    $valorDiaria = (float) $_POST['valorDiaria'];
    $status = $conexao->real_escape_string($_POST['status']);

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

$idQuarto = (int) $_GET['idQuarto'];

$sqlBusca = "SELECT * FROM quarto WHERE idQuarto = $idQuarto";
$resultado = $conexao->query($sqlBusca);

if ($resultado->num_rows == 0) {
    echo "Quarto não encontrado!";
    exit;
}

$linha = $resultado->fetch_assoc();
?>
