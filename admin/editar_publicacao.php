<?php

include("../config/conexao.php");

$id = $_POST['id'];

$evento_id =
$_POST['evento_id'];

$descricao =
$_POST['descricao'];

$publicado =
$_POST['publicado'];

$sqlImagem =
$conexao->query(
"SELECT imagem
 FROM eventos_site
 WHERE id='$id'"
);

$dados =
$sqlImagem->fetch_assoc();

$caminhoImagem =
$dados['imagem'];

if(
isset($_FILES['imagem']) &&
$_FILES['imagem']['name'] != ""
){

    $nomeImagem =
    time() . "_" .
    $_FILES['imagem']['name'];

    move_uploaded_file(

        $_FILES['imagem']['tmp_name'],

        "../uploads/eventos/" .
        $nomeImagem
    );

    $caminhoImagem =
    "uploads/eventos/" .
    $nomeImagem;
}

$sql = "
UPDATE eventos_site
SET

evento_id='$evento_id',
descricao='$descricao',
imagem='$caminhoImagem',
publicado='$publicado'

WHERE id='$id'
";

$conexao->query($sql);

header(
"Location: eventos_site.php"
);