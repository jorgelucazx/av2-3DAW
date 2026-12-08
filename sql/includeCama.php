<?php 

    $sql = "INSERT INTO cama(idQuarto,numero,tipo,caracteristicas) VALUES ('$idQuarto','$numero','$tipo','$caracteristicas')";
    
    $result = $conexao->query($sql);

?>
