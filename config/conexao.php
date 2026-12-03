<?php

    $host = "localhost";
    $user = "root";
    $senha = "";
    $database = "casa70";

    $conexao = new mysqli($host, $user, $senha, $database);

    if ($conexao->connect_error) {
        die("Falha na conexão: " . $conexao->connect_error);
    }

?>