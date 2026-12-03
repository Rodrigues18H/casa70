<?php

    session_start();
    include("../config/conexao.php");
    include("../includes/notificacao.php");
    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit();
    }

    //codigo para cadastrar um cliente
    if(isset($_POST['cadastrar'])) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];
        $endereco = $_POST['endereco'];


        $sql = "INSERT INTO clientes (nome, telefone, email, endereco) VALUES ('$nome', '$telefone', '$email', '$endereco')";

        if ($conexao->query($sql) === TRUE) {
            $_SESSION['mensagem'] = "Cliente cadastrado com sucesso!";
            $_SESSION['tipo_msg'] = "success";
        } else {
            $_SESSION['mensagem'] = "Erro ao cadastrar cliente!";
            $_SESSION['tipo_msg'] = "error";
        }

        header("Location: clientes.php");
        exit();
    }

    if (isset($_POST['confirmar_exclusao'])) {
        $id = $_POST['id_excluir'];
        $conexao->query("DELETE FROM clientes WHERE id = $id");
        $_SESSION['mensagem'] = "Cliente excluído com sucesso!";
        $_SESSION['tipo_msg'] = "error";

        header("Location: clientes.php");
        exit();
    }

    $cliente_editar = null;

    // código para buscar um cliente para edição
    if(isset($_GET['editar'])){
        $id = $_GET['editar'];

        $res = $conexao->query("SELECT * FROM clientes WHERE id=$id");
        $cliente_editar = $res->fetch_assoc();
    }

    $editar = false;

    // código para atualizar um cliente
    if(isset($_GET['editar'])){
        $editar = true;
        $id = $_GET['editar'];

        $result = $conexao->query("SELECT * FROM clientes WHERE id=$id");
        $dados = $result->fetch_assoc();

        $nome = $dados['nome'];
        $telefone = $dados['telefone'];
        $email = $dados['email'];
        $endereco = $dados['endereco'];

        if(isset($_POST['atualizar'])){
            $id = $_POST['id'];
            $nome = $_POST['nome'];
            $telefone = $_POST['telefone'];
            $email = $_POST['email'];
            $endereco = $_POST['endereco'];

            $sql = "UPDATE clientes SET 
                nome='$nome',
                telefone='$telefone',
                email='$email',
                endereco='$endereco'
                WHERE id=$id";

            $conexao->query($sql);

            $_SESSION['mensagem'] = "Cliente atualizado com sucesso!";
            $_SESSION['tipo_msg'] = "info";
            header("Location: clientes.php");
            exit();
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboarde.css">
    <link rel="stylesheet" href="../css/clientess.css">
    <title>Clientes - casa70</title>
</head>
<body>
    <!-- Area do meu cabeçalho -->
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

        <!-- Menu Lateral -->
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

        <!-- Conteudo principal -->
        <div class="content">
            <div class="topo-clientes">
                <div>
                    <h2>Cadastro de clientes</h2>
                    <p>Gerencie seus clientes</p>
                </div>
                <a href="#" class="btn-novo" onclick="abrirModal()">
                    <i class="fas fa-plus"></i> Novo Cliente
                </a>
            </div>

            <input type="text" id="buscar"  placeholder="Buscar cliente..." class="search">
            

            <h2>Lista de Clientes</h2>
            
            <!-- Algoritmo para cirar os cartões de informações de clientes -->
            <div class="clientes-container">

                <?php
                $result = $conexao->query("SELECT * FROM clientes");
 
                while($row = $result->fetch_assoc()){

                    // contar eventos desse cliente
                    $id_cliente = $row['id'];
                    $res = $conexao->query("SELECT COUNT(*) as total FROM eventos WHERE cliente_id=$id_cliente");
                    $dados = $res->fetch_assoc();
                    $total_eventos = $dados['total'];

                    echo "
                    <div class='cliente-card'>

                        <div class='cliente-topo'>
                            <div class='icone'>
                                <i class='fa fa-user'></i>
                            </div>

                            <span class='badge'>{$total_eventos} evento(s)</span>
                        </div>

                        <h3>{$row['nome']}</h3>

                        <p><i class='fa fa-phone'></i> {$row['telefone']}</p>
                        <p><i class='fa fa-envelope'></i> {$row['email']}</p>
                        <p><i class='fa fa-map-marker-alt'></i> {$row['endereco']}</p>

                        <div class='acoes'>
                            <a href='clientes.php?editar={$row['id']}'>
                                <i class='fa fa-edit'></i>
                            </a>
                            <button type='button' class='btn-excluir' data-id='{$row['id']}' data-nome='{$row['nome']}'>
                                <i class='fa fa-trash'></i>
                            </button>
                        </div>

                    </div>
                    ";
                }
                ?> 
            </div>

        </div>
    </div>

    <script>
        function abrirModal(){
            document.getElementById("modalCliente").style.display = "block";
        }

        function fecharModal(){
            document.getElementById("modalCliente").style.display = "none";
        }

        // script para procurar um determinado cliente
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

        //script para editar um cliente "Se veio ?editar=..., abrir o modal:"
        <?php if($cliente_editar){ ?>
            document.addEventListener("DOMContentLoaded", function(){
                document.getElementById("modalEditar").style.display = "block";
            });
        <?php } ?>

        function fecharModalEditar(){
            document.getElementById("modalEditar").style.display="none";
        }

        document.addEventListener("DOMContentLoaded", function(){
            const modalExcluir = document.getElementById("modalExcluir");
            const botoesExcluir = document.querySelectorAll(".btn-excluir");
            const fecharExcluir = document.getElementById("fecharExcluir");

            botoesExcluir.forEach(botao => {
                botao.addEventListener("click", function(){
                    modalExcluir.style.display = "flex";
                    document.getElementById("idExcluir").value = this.dataset.id;
                    document.getElementById("textoExcluir").innerHTML =
                        "Deseja realmente excluir o cliente <b>" +
                        this.dataset.nome +
                        "</b>?";
                });
            });

            fecharExcluir.onclick = function(){
                modalExcluir.style.display = "none";
            };

            window.onclick = function(event){
                if(event.target == modalExcluir){
                    modalExcluir.style.display = "none";
                }
            };
        });
    </script>
    <script src="../js/sidebar-toggle.js"></script>
    <script src="../js/menu-active.js"></script>
</body>

<!-- Div para abrir o Modal que serve para cadastrar cliente -->
<div id="modalCliente" class="modal">

    <div class="modal-content">
        <span class="fechar" onclick="fecharModal()">&times;</span>

        <h2>Novo Cliente</h2>

        <form method="POST">
            <input type="text" name="nome" placeholder="Nome" required><br>
            <input type="text" name="telefone" placeholder="Telefone" required><br>
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="text" name="endereco" placeholder="Endereço" required><br>

            <button type="submit" name="cadastrar">Salvar</button>
        </form>

    </div>

</div>

<!-- Div para abrir o modal que serve para editar algum cliente -->
<div id="modalEditar" class="modal">

    <div class="modal-content">
        <span class="fechar" onclick="fecharModalEditar()">&times;</span>

        <h2>Editar Cliente</h2>

        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $cliente_editar['id'] ?? ''; ?>">

            <input type="text" name="nome" placeholder="Nome"
            value="<?php echo $cliente_editar['nome'] ?? ''; ?>" required><br>

            <input type="text" name="telefone" placeholder="Telefone"
            value="<?php echo $cliente_editar['telefone'] ?? ''; ?>" required><br>

            <input type="email" name="email" placeholder="Email"
            value="<?php echo $cliente_editar['email'] ?? ''; ?>" required><br>

            <input type="text" name="endereco" placeholder="Endereço"
            value="<?php echo $cliente_editar['endereco'] ?? ''; ?>" required><br>

            <button type="submit" name="atualizar">Atualizar</button>
        </form>

    </div>

</div>

<!-- Modal de confirmação de exclusão -->
<div id="modalExcluir" class="modal">

    <div class="modal-content">
        <span class="fechar" id="fecharExcluir">&times;</span>

        <h2>Excluir Cliente</h2>

        <p id="textoExcluir"></p>

        <form method="POST">
            <input type="hidden" name="id_excluir" id="idExcluir">
            <button type="submit" name="confirmar_exclusao" class="btn-danger">Excluir</button>
        </form>

    </div>

</div>

</html>