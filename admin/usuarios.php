<?php

    session_start();
    include("../config/conexao.php");
    include("../includes/notificacao.php");

    // Verificar se o usuário está logado
    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit();
    }

    // Verificar se o usuário é admin
    if ($_SESSION['tipo'] != 'admin') {
        echo "Acesso negado!";
        exit();
    }

    //Salvar novo usuário no banco de dados
    if(isset($_POST['salvar'])){

        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $tipo = $_POST['tipo'];
        $codigo = strtoupper(substr(md5(uniqid()), 0, 8));
        $codigoHash = password_hash( $codigo, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios
        (nome, email, senha, tipo, codigo_recuperacao)
        VALUES('$nome', '$email', '$senha', '$tipo', '$codigoHash')";

        $conexao->query($sql);

        $_SESSION['mensagem'] = "Usuário cadastrado com sucesso!";
        $_SESSION['tipo_msg'] = "success";

        $_SESSION['codigo_recuperacao'] = $codigo;
        header("Location: usuarios.php");
        exit();
    }

    //Atualizar um usuário
    if(isset($_POST['atualizar'])){

        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $tipo = $_POST['tipo'];

        $sql = "UPDATE usuarios SET
        nome='$nome',
        email='$email',
        tipo='$tipo'
        WHERE id='$id'";

        $conexao->query($sql);

        $_SESSION['mensagem'] = "Usuário atualizado com sucesso!";
        $_SESSION['tipo_msg'] = "info";
        header("Location: usuarios.php");
        exit();
    }

    //Excluir um usuário
    if(isset($_POST['confirmar_exclusao'])){

        $id = $_POST['id_excluir'];

        $sql = "DELETE FROM usuarios
        WHERE id='$id'";

        $conexao->query($sql);

        $_SESSION['mensagem'] = "Usuário excluído com sucesso!";
        $_SESSION['tipo_msg'] = "error";
        if($_SESSION['id'] == $id){
            session_destroy();
            header("Location: login.php");
            exit();
        }else{
            header("Location: usuarios.php");
            exit();
        }
    }
?>

<?php
    // Buscar todos os usuários do banco de dados
    $usuarios = $conexao->query("SELECT * FROM usuarios");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboarde.css">
    <link rel="stylesheet" href="../css/clientess.css">
    <link rel="stylesheet" href="../css/usuario.css">
    <title>Usuarios Casa - 70</title>
    <style>
        .codigo-box{
            background:#f4f4f4;
            padding:15px;
            margin:20px 0;
            font-size:22px;
            font-weight:bold;
            text-align:center;
            letter-spacing:3px;
            border-radius:10px;
        }
    </style>
</head>
<body>
    <header>
        <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
        <div class="logo">
            <div class="logo-imagem">
                <img src="../imagens/segunda imagem casa 70.jpg" alt="Logo Casa 70">
            </div>
            <div>
                <span class="span_logo">Casa 70</span><br>
                <span class="span_subtitulo">Sistema de gestão de eventos</span>
            </div>
        </div>
        <div>
            <a href="logout.php">
                <i class="fa fa-sign-out-alt"></i>
                Sair
            </a>
        </div>
    </header>

    <div class="container">

        <!-- MENU LATERAL -->
        <div class="sidebar">
            <h3>
                <i class="fa fa-bars"></i> 
                Menu
            </h3>
            <a href="dashboard.php">
                <i class="fa fa-th-large"></i>
                Dashboard
            </a>
            <a href="clientes.php">
                <i class="fa fa-users"></i>
                Clientes
            </a>
            <a href="eventos.php">
                <i class="fa-solid fa-table-list"></i>
                Eventos
            </a>
            <a href="pagamentos.php">
                <i class="fa fa-money-bill"></i>
                Pagamentos
            </a>
            <a href="calendario.php">
                <i class="fa fa-calendar"></i> 
                Calendário
            </a>

            <?php if($_SESSION['tipo'] == 'admin') { ?>
                    <a href="usuarios.php">
                        <i class="fa-solid fa-user-group"></i>
                        Usuários
                    </a>
                    <a href="relatorios.php">
                        <i class="fa fa-chart-bar"></i>
                        Relatórios
                    </a>
            <?php } ?>

            <a href="eventos_site.php">
                <i class="fa-solid fa-globe"></i>
                Publicações do Site
            </a>
        </div>

        <div class="content">
            <div class="topo-clientes">
                <div>
                    <h2>Cadastro de usuários</h2>
                    <p>Gerencie seus funcionários</p>
                </div>
                <a href="#" class="btn-novo" onclick="abrirModal()">
                    <i class="fas fa-plus"></i> Novo Funcionário
                </a>
            </div>

            <input type="text" id="buscar"  placeholder="Buscar usuário..." class="search">

            <!-- Algoritmo para listar os usuários no mesmo estilo dos clientes -->
            <div class="clientes-container">

                <?php while($user = $usuarios->fetch_assoc()) { ?>

                    <div class="cliente-card">

                        <div class="cliente-topo">

                            <div class="icone">
                                <i class="fa fa-user"></i>
                            </div>

                            <span class="badge">
                                <?php echo $user['tipo']; ?>
                            </span>

                        </div>

                        <h3><?php echo $user['nome']; ?></h3>

                        <p>
                            <i class="fa fa-envelope"></i>
                            <?php echo $user['email']; ?>
                        </p>

                        <div class="acoes">

                            <button
                                class="btn-editar"

                                data-id="<?php echo $user['id']; ?>"

                                data-nome="<?php echo $user['nome']; ?>"

                                data-email="<?php echo $user['email']; ?>"

                                data-tipo="<?php echo $user['tipo']; ?>"
                            >

                                <i class="fa fa-edit"></i>

                            </button>

                            <button
                                class="btn-excluir"

                                data-id="<?php echo $user['id']; ?>"

                                data-nome="<?php echo $user['nome']; ?>"
                            >

                                <i class="fa fa-trash"></i>

                            </button>

                        </div>

                    </div>

                <?php } ?>

            </div>
            
        </div>
    </div>

    <!-- Modal para editar um usuário -->
    <div class="modal" id="modalEditar">

        <div class="modal-content">

            <span id="fecharEditar" style="cursor: pointer;">&times;</span>

            <h2>Editar Usuário</h2>

            <form method="POST">

                <input type="hidden"
                    name="id"
                    id="edit-id">

                <input type="text"
                    name="nome"
                    id="edit-nome"
                    required>

                <input type="email"
                    name="email"
                    id="edit-email"
                    required>

                <select name="tipo"
                        id="edit-tipo">

                    <option value="admin">
                        Administrador
                    </option>

                    <option value="funcionario">
                        Funcionário
                    </option>

                </select>

                <button type="submit"
                        name="atualizar">

                    Atualizar

                </button>

            </form>

        </div>

    </div>

    <!-- Modal para excluir um usuário -->
    <div class="modal" id="modalExcluir">

        <div class="modal-content">

            <span id="fecharExcluir">&times;</span>

            <h2>Excluir Usuário</h2>

            <p id="textoExcluir"></p>

            <form method="POST">

                <input type="hidden"
                    name="id_excluir"
                    id="idExcluir">

                <button type="submit"
                        name="confirmar_exclusao"
                        class="btn-danger">

                    Excluir

                </button>

            </form>

        </div>

    </div>

    <!-- Modal para mostrar o código de recuperação -->
    <div class="modal" id="modalCodigo">

        <div class="modal-content">

            <h2>Código de Recuperação da Senha</h2>

            <p>
                Guarde este código.
                Ele será necessário caso se esqueça da senha.
            </p>

            <div class="codigo-box">

                <?php
                if(isset($_SESSION['codigo_recuperacao'])){
                    echo $_SESSION['codigo_recuperacao'];
                }
                ?>

            </div>

            <button onclick="copiarCodigo()">
                Copiar Código
            </button>
            <button onclick="fecharModalCodigo()">Fechar</button>
        </div>

    </div>

    <!-- Abrir o modal automaticamente se o código de recuperação estiver definido na sessão -->
    <?php if(isset($_SESSION['codigo_recuperacao'])){ ?>

        <script>
            window.onload = function(){
                document.getElementById("modalCodigo").style.display = "flex";
            }
        </script>

    <?php

        unset($_SESSION['codigo_recuperacao']);

    } ?>

    <script>
        function abrirModal(){
            document.getElementById("modalfuncionario").style.display = "block";
        }

        function fecharModal(){
            document.getElementById("modalfuncionario").style.display = "none";
        }

        // busca por nome nos cards
        document.getElementById("buscar").addEventListener("keyup", function(){
            let termo = this.value.toLowerCase();
            let cards = document.querySelectorAll(".cliente-card");

            cards.forEach(card => {
                let nome = card.querySelector("h3").innerText.toLowerCase();

                if(nome.includes(termo)){
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        });

    </script>

    <!-- Script para editar um usuário -->
    <script>

        const modalEditar =
        document.getElementById("modalEditar");

        const botoesEditar =
        document.querySelectorAll(".btn-editar");

        const fecharEditar =
        document.getElementById("fecharEditar");

        botoesEditar.forEach(botao => {

            botao.addEventListener("click", () => {

                modalEditar.style.display = "flex";

                document.getElementById("edit-id").value =
                botao.dataset.id;

                document.getElementById("edit-nome").value =
                botao.dataset.nome;

                document.getElementById("edit-email").value =
                botao.dataset.email;

                document.getElementById("edit-tipo").value =
                botao.dataset.tipo;

            });

        });

        fecharEditar.onclick = () => {
            modalEditar.style.display = "none";
        }

        window.onclick = function(event){

            if(event.target == modalEditar){
                modalEditar.style.display = "none";
            }

        }

    </script>

    <!-- Script para excluir um usuário -->
    <script>

        const modalExcluir = document.getElementById("modalExcluir");

        const botoesExcluir = document.querySelectorAll(".btn-excluir");

        const fecharExcluir = document.getElementById("fecharExcluir");

        botoesExcluir.forEach(botao => {

            botao.addEventListener("click", () => {

                modalExcluir.style.display = "flex";

                document.getElementById("idExcluir").value =
                botao.dataset.id;

                document.getElementById("textoExcluir").innerHTML =
                "Deseja realmente excluir <b>" +
                botao.dataset.nome +
                "</b>?";

            });

        });

        fecharExcluir.onclick = () => {
            modalExcluir.style.display = "none";
        }

        window.onclick = function(event){

            if(event.target == modalExcluir){
                modalExcluir.style.display = "none";
            }

        }

    </script>


    <!-- script para copiar o código de recuperação -->
    <script>
        function copiarCodigo(){
            const codigo = document.querySelector(".codigo-box").innerText;
            navigator.clipboard.writeText(codigo);
        }
    </script>

    <!-- script para fechar o modal do código de recuperação -->
    <script>
        function fecharModalCodigo(){
            document.getElementById("modalCodigo").style.display = "none";
        }
    </script>
    <script src="../js/sidebar-toggle.js"></script>
    <script src="../js/menu-active.js"></script>

</body>

<!-- FORMULARIOS DE CADSATRO DE FUNCIONARIOS -->
<div id="modalfuncionario" class="modal">
    <div class="modal-content">
        <span class="fechar" onclick="fecharModal()">&times;</span>
        
        <h2>Novo Funcionário</h2>
        
        <form method="POST">
            <input type="text" name="nome" placeholder="Nome" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>

            <select name="tipo" required>
                <option value="">Tipo de usuário</option>
                <option value="admin">Administrador</option>
                <option value="funcionario">Funcionário</option>
            </select>

            <button type="submit" name="salvar">
                Salvar
            </button>
        </form>
    </div>
</div>

</html>