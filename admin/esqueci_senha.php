<?php

    include("../config/conexao.php");
    include("../includes/notificacao.php");

    if(isset($_POST['verificar'])){

        $email = $conexao->real_escape_string($_POST['email']);
        $codigo = $_POST['codigo'];

        $sql = "SELECT * FROM usuarios WHERE email='$email'";
        $result = $conexao->query($sql);

        if($result && $result->num_rows > 0) {
            $usuario = $result->fetch_assoc();
            if(password_verify($codigo, $usuario['codigo_recuperacao'])) {
                $_SESSION['recuperacao_email'] = $email;
                header("Location: nova_senha.php");
                exit();
            }
        }

        $_SESSION['mensagem'] = "Email ou código de recuperação inválidos!";
        $_SESSION['tipo_msg'] = "error";

    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="../css/login.css">
    <title>Redefinir Senha</title>
</head>
<body>
    <main>
        <div class="div_logo">
            <img src="../imagens/segunda imagem casa 70.jpg" alt="Logo da casa 70">
        </div>

        <h2>Recuperar Senha</h2>
        <form method="POST">
            <label for="email">Digite seu Email: </label><br>
            <input type="email" name="email" id="email" placeholder="Email" required>
            <label for="codigo">Digite o seu codigo de recuperação: </label>
            <input type="text" name="codigo" id="codigo" placeholder="Código de recuperação" required>
            <button type="submit" name="verificar">
                Continuar
            </button>
        </form>
        <div class="div_esqueci">
            <a href="login.php">
                Voltar ao login
            </a>
        </div>
    </main>
</body>
</html>