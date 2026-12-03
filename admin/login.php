<?php

    session_start();

    //Busca o arquivo que faz conexão com o banco de dados
    include("../config/conexao.php");
    include("../includes/notificacao.php");

    //Verifica se o formulário de login foi enviado
    if(isset($_POST['entrar'])){

        $email = $_POST['email'];
        $senha = $_POST['senha'];

        $sql = "SELECT * FROM usuarios
        WHERE email='$email'";

        $result = $conexao->query($sql);

        if($result->num_rows > 0){

            $usuario = $result->fetch_assoc();

            if(password_verify($senha, $usuario['senha'])){

                $_SESSION['id'] = $usuario['id'];

                $_SESSION['usuario'] = $usuario['nome'];
                $_SESSION['tipo'] = $usuario['tipo'];

                header("Location: dashboard.php");
                exit();

            } else {

                $_SESSION['mensagem'] = "Senha incorreta!";
                $_SESSION['tipo_msg'] = "error";

            }

        } else {

            $_SESSION['mensagem'] = "Usuário não encontrado!";
            $_SESSION['tipo_msg'] = "error";

        }
    }
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="../css/login.css">
    <title>Login - casa 70</title>
</head>
<body>
    <main>
        <div class="div_logo">
            <img src="../imagens/segunda imagem casa 70.jpg" alt="Logo da casa 70">
        </div>

        <h2>Casa 70 - Sistema de Administração</h2>
        <form method="POST">
            <label for="email">Insira seu email:</label><br>
            <input type="email" id="email" name="email" placeholder="Email" required><br>
            <label for="senha">Insira sua senha:</label><br>
            <input type="password" id="senha" name="senha" placeholder="Senha" required><br>
            <button type="submit" name="entrar">Entrar</button>
        </form>

        
        <div class="div_esqueci">
            <a href="esqueci_senha.php">
                Esqueceu a senha?
            </a>
        </div>
    </main>
</body>
</html>
