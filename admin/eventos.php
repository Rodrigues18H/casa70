<?php
    session_start();
    include("../config/conexao.php");
    include("../includes/notificacao.php");
    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit();
    }

    // CODIGO PARA SALVAR EVENTO
    if(isset($_POST['salvar'])){
        $nome_evento = $_POST['nome_evento'];
        $cliente_id = $_POST['cliente_id'];
        $usuario_id = $_SESSION['id'];
        $tipo = $_POST['tipo_evento'];
        $data = $_POST['data_evento'];
        $hora = $_POST['hora_evento'];
        $convidados = $_POST['convidados'];
        $status = $_POST['status'];

        // VERIFICAR SE JÁ EXISTE EVENTO NA DATA
        $verifica = $conexao->query("SELECT * FROM eventos WHERE data_evento='$data'");

        // SE EXISTIR, MOSTRAR MENSAGEM DE ERRO
        if($verifica->num_rows > 0){
            $_SESSION['mensagem'] = "Já existe um evento nesta data!";
            $_SESSION['tipo_msg'] = "error";
        }
        // SE NÃO EXISTIR, INSERIR O NOVO EVENTO no banco de dados 
        else {
            $sql = "INSERT INTO eventos 
            (nome_evento, cliente_id, usuario_id, tipo_evento, data_evento, hora_evento, convidados, status)
            VALUES ('$nome_evento','$cliente_id','$usuario_id','$tipo','$data','$hora','$convidados','$status')";

            // EXECUTAR A QUERY E REDIRECIONAR PARA A PÁGINA DE EVENTOS
            $conexao->query($sql);
            $_SESSION['mensagem'] = "Evento cadastrado com sucesso!";
            $_SESSION['tipo_msg'] = "success";
            header("Location: eventos.php");
            exit();
        }
    }

    //CODIGO PARA ATUALIZAR EVENTO
    if(isset($_POST['atualizar'])){

        $id = $_POST['id'];

        $nome = $_POST['nome_evento'];

        $tipo = $_POST['tipo_evento'];

        $data = $_POST['data_evento'];

        $hora = $_POST['hora_evento'];

        $convidados = $_POST['convidados'];

        $status = $_POST['status'];

        $sql = "UPDATE eventos SET

        nome_evento='$nome',
        tipo_evento='$tipo',
        data_evento='$data',
        hora_evento='$hora',
        convidados='$convidados',
        status='$status'

        WHERE id='$id'";

        if($conexao->query($sql)){
            $_SESSION['mensagem'] = "Evento atualizado!";
            $_SESSION['tipo_msg'] = "info";
        }

        header("Location: eventos.php");
        exit();

    }

    //CODIGO PARA EXCLUIR EVENTO
    if(isset($_POST['confirmar_exclusao'])){

        $id = $_POST['id_excluir'];

        $sql = "DELETE FROM eventos
        WHERE id='$id'";

        if($conexao->query($sql)){
            $_SESSION['mensagem'] = "Evento excluído!";
            $_SESSION['tipo_msg'] = "error";
        }

        header("Location: eventos.php");
        exit();

    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/events.css">
    <link rel="stylesheet" href="../css/dashboarde.css">
    <title>Eventos - casa 70</title>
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

            <div class="topo-eventos">
                <div>
                    <h2>Eventos</h2>
                    <p>Gerencie todos os eventos da Casa 70</p>
                </div>

                <a href="#" class="btn-novo" onclick="abrirModalEvento()">
                    <i class="fa fa-plus"></i> Novo Evento
                </a>
            </div>

            <div class="filtros">

                <input type="text" id="buscarEvento" placeholder="Buscar eventos..." class="search">

                <select id="filtroTipo">
                    <option value="">Todos os tipos</option>
                    <option value="Casamento">Casamento</option>
                    <option value="Aniversario">Aniversário</option>
                </select>

                <select id="filtroStatus">
                    <option value="">Todos os status</option>
                    <option value="Confirmado">Confirmado</option>
                    <option value="Pendente">Pendente</option>
                </select>

            </div>
              
            <h2>Lista de Eventos</h2>
            <div class="table-responsive">
            <table class="tabela-eventos">

                <tr>
                    <th>Evento</th>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Cliente</th>
                    <th>Convidados</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>

                <?php
                    $sql = "SELECT eventos.*, clientes.nome 
                            FROM eventos
                            JOIN clientes ON eventos.cliente_id = clientes.id";

                    $result = $conexao->query($sql);
                    
                    
                        while($row = $result->fetch_assoc()){

                                $status = strtolower($row['status']);

                                $classe =
                                ($status == "confirmado")
                                ? "status-confirmado"
                                : "status-pendente";
                            ?>

                            <tr class="linha-evento">

                                <td>
                                    <strong><?php echo $row['nome_evento']; ?></strong><br>
                                    <small>
                                        <?php echo $row['tipo_evento']; ?>
                                    </small>
                                </td>

                                <td>
                                    <i class="fa fa-calendar"></i>
                                    <?php echo $row['data_evento']; ?>
                                </td>

                                <td>
                                    <i class="fa fa-clock"></i>
                                    <?php echo $row['hora_evento']; ?>
                                </td>

                                <td>
                                    <?php echo $row['nome']; ?>
                                </td>

                                <td>
                                    <i class="fa fa-users"></i>
                                    <?php echo $row['convidados']; ?>
                                </td>

                                <td>
                                    <span class="<?php echo $classe; ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>

                                <td>
                                    <button
                                        class="btn-editar"
                                        data-id="<?php echo $row['id']; ?>"
                                        data-cliente="<?php echo $row['cliente_id']; ?>"
                                        data-nome="<?php echo $row['nome_evento']; ?>"
                                        data-tipo="<?php echo $row['tipo_evento']; ?>"
                                        data-data="<?php echo $row['data_evento']; ?>"
                                        data-hora="<?php echo $row['hora_evento']; ?>"
                                        data-convidados="<?php echo $row['convidados']; ?>"
                                        data-status="<?php echo $row['status']; ?>"
                                    >
                                        <i class="fa fa-edit"></i>
                                    </button>

                                    <button
                                        class="btn-excluir"
                                        data-id="<?php echo $row['id']; ?>"
                                        data-nome="<?php echo $row['nome_evento']; ?>"
                                    >
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>

                            </tr>

                        <?php 
                    
                    } ?>
                    
            </table>
            </div>
        </div>
    </div>

    <!-- SCRIPTS PARA FILTRAR, ABRIR E FECHAR MODAIS -->
    <script>
        document.getElementById("buscarEvento").addEventListener("keyup", function(){
            let termo = this.value.toLowerCase();
            let linhas = document.querySelectorAll(".linha-evento");

            linhas.forEach(linha => {
                let texto = linha.innerText.toLowerCase();

                if(texto.includes(termo)){
                    linha.style.display = "";
                } else {
                    linha.style.display = "none";
                }
            });
        });

        function abrirModalEvento(){
            document.getElementById("modalEvento").style.display = "block";
        }
        
        function fecharModalEvento(){
            document.getElementById("modalEvento").style.display = "none";
        }
    </script>


    <div class="modal" id="modalEditar">

        <div class="modal-content">

            <span id="fecharEditar">&times;</span>

            <h2>Editar Evento</h2>

            <form method="POST">

                <input type="hidden" name="id" id="edit-id">

                <input type="text" name="nome_evento" id="edit-nome" placeholder="Nome do evento" required>

                <input type="text" name="tipo_evento" id="edit-tipo" placeholder="Tipo" required>

                <input type="date" name="data_evento" id="edit-data" required>

                <input type="time" name="hora_evento" id="edit-hora" required>

                <input type="number" name="convidados" id="edit-convidados" required>

                <select name="status" id="edit-status">

                    <option value="Pendente">
                        Pendente
                    </option>

                    <option value="Confirmado">
                        Confirmado
                    </option>

                    <option value="Cancelado">
                        Cancelado
                    </option>

                </select>

                <button type="submit" name="atualizar">
                    Atualizar
                </button>

            </form>

        </div>

    </div>

    <div class="modal" id="modalExcluir">

        <div class="modal-content">

            <span id="fecharExcluir">&times;</span>

            <h2>Excluir Evento</h2>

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

    <div id="modalEvento" class="modal">

        <div class="modal-content">
            <span class="fechar" onclick="fecharModalEvento()">&times;</span>

            <h2>Novo Evento</h2>

            <form method="POST">

                <input type="text" name="nome_evento" placeholder="Nome do Evento" required><br>

                <input type="text" name="tipo_evento" placeholder="Tipo (Casamento, Aniversário)" required><br>

                <input type="date" name="data_evento" required><br>

                <input type="time" name="hora_evento" required><br>

                <input type="number" name="convidados" placeholder="Nº Convidados"><br>

                <select name="cliente_id" required>
                    <option value="">Selecione Cliente</option>
                    <?php
                    $clientes = $conexao->query("SELECT * FROM clientes");
                    while($c = $clientes->fetch_assoc()){
                        echo "<option value='{$c['id']}'>{$c['nome']}</option>";
                    }
                    ?>
                </select><br>

                <select name="status">
                    <option>Confirmado</option>
                    <option>Pendente</option>
                </select><br><br>

                <button type="submit" name="salvar">Salvar</button>

            </form>

        </div>

    </div>

    <!-- SCRIPTS PARA FILTRAR, ABRIR E FECHAR MODAIS PARA EXCLUSÃO DE EVENTOS -->
    <script>
        const modalExcluir = document.getElementById("modalExcluir");
        const botoesExcluir = document.querySelectorAll(".btn-excluir");
        const fecharExcluir = document.getElementById("fecharExcluir");

        botoesExcluir.forEach(botao => {
            botao.addEventListener("click", () => {
                modalExcluir.style.display = "flex";
                document.getElementById("idExcluir").value = botao.dataset.id;
                document.getElementById("textoExcluir").innerHTML =
                "Deseja excluir o evento <b>" +
                botao.dataset.nome +
                "</b>?";
            });
        });

        fecharExcluir.onclick = () => {
            modalExcluir.style.display = "none";
        }
    </script>

    <!-- SCRIPTS PARA FILTRAR, ABRIR E FECHAR MODAIS PARA EDIÇÃO DE UM EVENTO -->
    <script>
        const modalEditar = document.getElementById("modalEditar");
        const botoesEditar = document.querySelectorAll(".btn-editar");
        const fecharEditar = document.getElementById("fecharEditar");

        botoesEditar.forEach(botao => {
            botao.addEventListener("click", () => {
                modalEditar.style.display = "flex";
                document.getElementById("edit-id").value = botao.dataset.id;
                document.getElementById("edit-nome").value = botao.dataset.nome;
                document.getElementById("edit-tipo").value = botao.dataset.tipo;
                document.getElementById("edit-data").value = botao.dataset.data;
                document.getElementById("edit-hora").value = botao.dataset.hora;
                document.getElementById("edit-convidados").value = botao.dataset.convidados;
                document.getElementById("edit-status").value = botao.dataset.status;
            });
        });

        fecharEditar.onclick = () => {
            modalEditar.style.display = "none";
        }
    </script>
    <script src="../js/sidebar-toggle.js"></script>
    <script src="../js/menu-active.js"></script>
</body>
</html>
