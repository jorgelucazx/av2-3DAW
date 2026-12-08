
<?php

require_once "../sql/conexao.php";

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST["id"])) {

    $id = (int) $_POST["id"];

    if ($id <= 0) {
        echo "Preencha o ID corretamente!";
        exit;
    }

    require_once "../sql/excluirQuarto.php";

    echo json_encode($result);
    exit;
}

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Excluir Quarto</title>
    <link rel="stylesheet" href="../css/admin.css">

    <script>
        function ExcluirQuarto(){

    let id = document.getElementById("id").value;

    let xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function(){

        if(this.readyState == 4 && this.status == 200){
            document.getElementById("msg").innerHTML = this.responseText;
        }
        else if(this.readyState < 4){
            console.log("Resposta: " + this.readyState);
        }
        else{
            console.log("Requisição falhou: " + this.status);
        }
    }

    xmlhttp.open("POST", "excluirQuarto.php", true);

    xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xmlhttp.send("id=" + encodeURIComponent(id));

}
    <script/>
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
