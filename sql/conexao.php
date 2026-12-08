<?php 

    $server = "localhost";
    $user = "root";
    $pass = "";
    $database = "albergue";

    $conexao = new mysqli($server,$user,$pass,$database);
    if($conexao -> connect_error){
        die("Connection failed!");
    }

    $result = "";


?> 