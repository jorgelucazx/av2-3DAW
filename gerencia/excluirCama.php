<?php

require_once "../sql/conexao.php";

if (
    $_SERVER['REQUEST_METHOD'] == "GET" &&
    isset($_GET["idQuarto"], $_GET["numero"], $_GET["tipo"], $_GET["caracteristicas"])
) {


    $idQuarto =$_GET["idQuarto"];
    $numero = $_GET["numero"];
    $tipo = $_GET["tipo"];
    $caracteristicas = $_GET["caracteristicas"];

    require_once "../sql/includeCama.php";
   
    }

    $resp = json_encode($result);

    echo $resp;

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Incluir Cama</title>
    <link rel="stylesheet" href="../css/admin.css">

    <script>
  

       function IncluirCama(){

        let idQuarto = document.getElementById("idQuarto").value;
        let numero = document.getElementById("numero").value;
        let tipo = document.getElementById("tipo").value;
        let caracteristicas = document.getElementById("caracteristicas").value;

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

        xmlhttp.open("GET", "http://localhost:3000/gerencia/incluirCama.php?idQuarto=" + idQuarto
            + "&numero=" + numero
            + "&tipo=" + encodeURIComponent(tipo)
            + "&caracteristicas=" + encodeURIComponent(caracteristicas));

        xmlhttp.send(); 

    }
    </script>
</head>
<body>

    <main>
        <h2>Incluir Cama</h2>

        <form action="" method="GET">

            ID do quarto: <input type="number" id="idQuarto" min="1" required>
            <br>

            Número da cama: <input type="number" id="numero" min="1" required>
            <br>

            Tipo:
            <select id="tipo">
                <option value="Individual">Individual</option>
                <option value="Beliche superior">Beliche superior</option>
                <option value="Beliche inferior">Beliche inferior</option>
            </select>
            <br>

            Características: <input type="text" id="caracteristicas" maxlength="255">
            <br>

            <input type="button" value="Incluir Cama" onclick="IncluirCama()">

        </form>

        <p id="msg"></p>

        <a href="listarQuarto.php">Consultar quartos</a>
        <br>
        <a href="gerenciarCamas.php">Voltar</a>
    </main>

</body>
</html>
