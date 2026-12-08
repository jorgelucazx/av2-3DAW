
<?php

require_once "../sql/conexao.php";

if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET["numero"], $_GET["capacidade"], $_GET["descricao"], $_GET["valorDiaria"])) {

    $numero = $_GET["numero"];
    $capacidade = $_GET["capacidade"];
    $descricao = $_GET["descricao"];
    $valorDiaria = $_GET["valorDiaria"];

    $sql = "INSERT INTO quarto (numero, capacidade, descricao, valorDiaria)
            VALUES ('$numero', '$capacidade', '$descricao', '$valorDiaria')";

    if (mysqli_query($conexao, $sql)) {
        $result = "Quarto incluído com sucesso!";
    } else {
        $result = "Erro ao incluir quarto: " . mysqli_error($conexao);
    }

    echo json_encode($result);
    exit;
}

?>




  

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Incluir Quarto</title>
    <link rel="stylesheet" href="../css/admin.css">
    
<script>
     function IncluirQuarto(){

        let numero = document.getElementById("numero").value;
        let capacidade = document.getElementById("capacidade").value;
        let descricao = document.getElementById("descricao").value;
        let valorDiaria = document.getElementById("valorDiaria").value;

        let xmlhttp = new XMLHttpRequest;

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

        xmlhttp.open("GET", "incluirQuarto.php?numero=" + numero
            + "&capacidade=" + capacidade
            + "&descricao=" + encodeURIComponent(descricao)
            + "&valorDiaria=" + valorDiaria);

        xmlhttp.send();

    }


</script>
</head>
<body>
  


    <main>
        <h2>Incluir Quarto</h2>

        <form action="" method="GET">

            Número do quarto:
            <input type="number" id="numero" min="1" required>
            <br>

            Capacidade:
            <select id="capacidade">
                <option value="4">4 camas - Com banheiro</option>
                <option value="8">8 camas - Sem banheiro</option>
                <option value="12">12 camas - Com banheiro</option>
            </select>
            <br>

            Descrição:
            <input type="text" id="descricao" maxlength="255">
            <br>

            Valor da diária por cama:
            <input type="number" id="valorDiaria" step="0.01" min="0.01" required>
            <br>

            <input type="button" value="Incluir Quarto" onclick="IncluirQuarto()">

        </form>

        <p id="msg"></p>

        <a href="gerenciarQuartos.php">Voltar</a>
    </main>

</body>
</html>
