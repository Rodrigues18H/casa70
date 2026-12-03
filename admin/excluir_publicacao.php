<?php

include("../config/conexao.php");

$id = $_POST['id'];

/* buscar imagem */

$sql =
$conexao->query(
"SELECT imagem
 FROM eventos_site
 WHERE id='$id'"
);

$dados =
$sql->fetch_assoc();

/* apagar imagem física */

if(
file_exists(
"../" .
$dados['imagem']
)
){

    unlink(
    "../" .
    $dados['imagem']
    );
}

/* apagar registo */

$conexao->query(
"DELETE FROM eventos_site
 WHERE id='$id'"
);

header(
"Location: eventos_site.php"
);