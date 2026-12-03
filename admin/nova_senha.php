<?php

    include("../config/conexao.php");
    include("../includes/notificacao.php");

    if(!isset($_SESSION['recuperacao_email'])){
        header("Location: esqueci_senha.php");
        exit();
    }

    $email = $conexao->real_escape_string($_SESSION['recuperacao_email']);

    if(isset($_POST['salvar'])){

        $senha = $_POST['senha'];
        $confirmar = $_POST['confirmar_senha'];

        if($senha != $confirmar){

            $_SESSION['mensagem'] = "As senhas não coincidem!";
            $_SESSION['tipo_msg'] = "error";

        } else {

            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "UPDATE usuarios SET senha='$senhaHash', codigo_recuperacao=NULL WHERE email='$email'";

            if($conexao->query($sql)){
                unset($_SESSION['recuperacao_email']);
                $_SESSION['mensagem'] = "Senha atualizada com sucesso!";
                $_SESSION['tipo_msg'] = "success";
                header("Location: login.php");
                exit();
            } else {
                $_SESSION['mensagem'] = "Ocorreu um erro ao atualizar a senha.";
                $_SESSION['tipo_msg'] = "error";
            }

        }

    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/login.css">
    <title>Nova Senha</title>
</head>
<body>

    <main>
        <div class="div_logo">
            <img src="../imagens/segunda imagem casa 70.jpg" alt="Logo da casa 70">
        </div>

        <h2>Nova Senha</h2>

        <form method="POST" class="form-senha">
            <div class="input-group">
                <input type="password" name="senha" id="senha" placeholder="Nova senha" required>
                <i class="fa fa-eye toggle-password" onclick="mostrarSenha('senha', this)"></i>
            </div>
            <div class="input-group">
                <input type="password" name="confirmar_senha" id="confirmar_senha" placeholder="Confirmar senha" required>
                <i class="fa fa-eye toggle-password" onclick="mostrarSenha('confirmar_senha', this)"> </i>
            </div>
            <button type="submit" name="salvar">
                Atualizar Senha
            </button>
        </form>
    </main>

    <script>

        function mostrarSenha(idInput, icone){

            const input =
            document.getElementById(idInput);

            if(input.type === "password"){

                input.type = "text";

                icone.classList.remove("fa-eye");
                icone.classList.add("fa-eye-slash");

            } else {

                input.type = "password";

                icone.classList.remove("fa-eye-slash");
                icone.classList.add("fa-eye");

            }

        }

    </script>
</body>
</html>