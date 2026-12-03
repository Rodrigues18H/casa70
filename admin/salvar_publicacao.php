<?php

include("../config/conexao.php");

$evento_id = $_POST['evento_id'];
$descricao = $_POST['descricao'];
$publicado = $_POST['publicado'];

$imagem = $_FILES['imagem'];

$nomeImagem =
time() . "_" .
$imagem['name'];

move_uploaded_file(

    $imagem['tmp_name'],

    "../uploads/eventos/" .
    $nomeImagem
);

$caminho ="uploads/eventos/" . $nomeImagem;

$sql = "INSERT INTO eventos_site(

evento_id,
descricao,
imagem,
publicado

)

VALUES(

'$evento_id',
'$descricao',
'$caminho',
'$publicado'

)
";

$conexao->query($sql);

header("Location: eventos_site.php");