<?php
    session_start();
    include("../config/conexao.php");
    include("../includes/notificacao.php");

    if(!isset($_SESSION['usuario'])){
        header("Location: login.php");
        exit();
    }

    // SALVAR PAGAMENTO
    if(isset($_POST['salvar'])){
        $evento_id = $_POST['evento_id'];
        $total = $_POST['valor_total'];
        $pago = $_POST['valor_pago'];
        $saldo = $total - $pago;

        $sql = "INSERT INTO pagamentos 
        (evento_id, valor_total, valor_pago, saldo)
        VALUES ('$evento_id','$total','$pago','$saldo')";

        $conexao->query($sql);
        $_SESSION['mensagem'] = "Pagamento cadastrado com sucesso!";
        $_SESSION['tipo_msg'] = "success";
        header("Location: pagamentos.php");
        exit();
    }

    if(isset($_POST['atualizar'])){

        $id = $_POST['id'];

        $evento =
        $_POST['evento_id'];

        $total =
        $_POST['valor_total'];

        $pago =
        $_POST['valor_pago'];

        $saldo = $total - $pago;

        $sql = "UPDATE pagamentos SET

        evento_id='$evento',
        valor_total='$total',
        valor_pago='$pago',
        saldo='$saldo'

        WHERE id='$id'";

        if($conexao->query($sql)){
            $_SESSION['mensagem'] = "Pagamento atualizado!";
            $_SESSION['tipo_msg'] = "info";
        }

        header("Location: pagamentos.php");
        exit();

    }

    if(isset($_POST['confirmar_exclusao'])){

        $id = $_POST['id_excluir'];

        $sql = "DELETE FROM pagamentos
        WHERE id='$id'";

        if($conexao->query($sql)){

            $_SESSION['mensagem'] =
            "Pagamento excluído com sucesso!";

            $_SESSION['tipo_msg'] =
            "error";

        } else {

            $_SESSION['mensagem'] =
            "Erro ao excluir pagamento!";

            $_SESSION['tipo_msg'] =
            "error";

        }

        header("Location: pagamentos.php");
        exit();

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/events.css">
    <link rel="stylesheet" href="../css/dashboarde.css">
    <title>Pagamentos - Casa 70</title>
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
                Eventos do Site
            </a>
        </div>

        <div class="content">

            <div class="topo-eventos">
                <div>
                    <h2>Pagamentos</h2>
                    <p>Controle financeiro dos Eventos</p>
                </div>
                <a href="#" class="btn-novo" onclick="abrirModalPagamento()">
                    <i class="fa fa-plus"></i> Novo Pagamento
                </a>
            </div>

            <div class="filtros">
                <input type="text" id="buscarPagamento" placeholder="Buscar pagamentos..." class="search">
            </div>

            <h2>Lista de Pagamentos</h2>

            <div class="table-responsive">
            <table class="tabela-eventos">

                <tr>
                    <th>Evento</th>
                    <th>Valor Total</th>
                    <th>Valor Pago</th>
                    <th>Saldo Restante</th>
                    <th>Ações</th>
                </tr>

                <?php
                    $sql = "SELECT pagamentos.*, eventos.nome_evento 
                        FROM pagamentos
                        JOIN eventos ON pagamentos.evento_id = eventos.id";

                    $result = $conexao->query($sql);

                    while($row = $result->fetch_assoc()) { ?>

                        <tr class="linha-evento">

                            <td>
                                <strong>
                                    <?php echo $row['nome_evento']; ?>
                                </strong>
                            </td>

                            <td>
                                <?php echo number_format((float)$row['valor_total'], 2, ',', '.'); ?> Kz
                            </td>

                            <td style="color:green;">

                                <?php echo number_format((float)$row['valor_pago'], 2, ',', '.'); ?> Kz

                            </td>

                            <td style="color:red;">

                                <?php echo number_format((float)$row['saldo'], 2, ',', '.'); ?> Kz

                            </td>

                            <td>

                                <button
                                    class="btn-editar"
                                    data-id="<?php echo $row['id']; ?>"
                                    data-evento-id="<?php echo $row['evento_id']; ?>"
                                    data-evento="<?php echo $row['nome_evento']; ?>"
                                    data-total="<?php echo $row['valor_total']; ?>"
                                    data-pago="<?php echo $row['valor_pago']; ?>"
                                    data-saldo="<?php echo $row['saldo']; ?>"
                                >
                                    <i class="fa fa-edit"></i>
                                </button>

                                <button
                                    class="btn-excluir"
                                    data-id="<?php echo $row['id']; ?>"
                                    data-evento="<?php echo $row['nome_evento']; ?>"
                                >
                                    <i class="fa fa-trash"></i>
                                </button>

                            </td>

                        </tr>

                        <?php } ?>
                
            </table>
            </div>
        </div>
    </div>

    
    <div class="modal" id="modalEditar">

        <div class="modal-content">

            <span id="fecharEditar">&times;</span>

            <h2>Editar Pagamento</h2>

            <form method="POST">

                <input type="hidden"
                    name="id"
                    id="edit-id">

                <input type="hidden"
                    name="evento_id"
                    id="edit-evento-id">

                <input type="text"
                    id="edit-evento"
                    disabled>

                <input type="number"
                    name="valor_total"
                    id="edit-total"
                    required>

                <input type="number"
                    name="valor_pago"
                    id="edit-pago"
                    required>

                <button type="submit"
                        name="atualizar">

                    Atualizar

                </button>

            </form>

        </div>

    </div>

    <div class="modal" id="modalExcluir">
        <div class="modal-content">
            <span id="fecharExcluir">&times;</span>
            <h2>Excluir Pagamento</h2>
            <p id="textoExcluir"></p>
            <form method="POST">
                <input type="hidden" name="id_excluir" id="idExcluir">
                <button type="submit" name="confirmar_exclusao" class="btn-danger">
                    Excluir
                </button>
            </form>
        </div>
    </div>

    <script>
        function abrirModalPagamento(){
            document.getElementById('modalPagamento').style.display = 'block';
        }

        function fecharModalPagamento(){
            document.getElementById('modalPagamento').style.display = 'none';
        }

        
        document.getElementById("buscarPagamento").addEventListener("keyup", function(){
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
    </script>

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

                document.getElementById("edit-evento-id").value =
                botao.dataset.eventoId;

                document.getElementById("edit-evento").value =
                botao.dataset.evento;

                document.getElementById("edit-total").value =
                botao.dataset.total;

                document.getElementById("edit-pago").value =
                botao.dataset.pago;

            });

        });

        fecharEditar.onclick = () => {

            modalEditar.style.display = "none";

        }

    </script>

    <script>

        const modalExcluir =
        document.getElementById("modalExcluir");

        const botoesExcluir =
        document.querySelectorAll(".btn-excluir");

        const fecharExcluir =
        document.getElementById("fecharExcluir");

        botoesExcluir.forEach(botao => {

            botao.addEventListener("click", () => {

                modalExcluir.style.display = "flex";

                document.getElementById("idExcluir").value =
                botao.dataset.id;

                document.getElementById("textoExcluir").innerHTML =
                "Deseja realmente excluir o pagamento do evento <b>" +
                botao.dataset.evento +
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
    <script src="../js/sidebar-toggle.js"></script>
    <script src="../js/menu-active.js"></script>

</body>

<div id="modalPagamento" class="modal">

    <div class="modal-content">
        <span class="fechar" onclick="fecharModalPagamento()">&times;</span>

        <h2>Novo Pagamento</h2>

        <form method="POST">

            <select name="evento_id" required>
                <option value="">Selecione Evento</option>
                <?php
                $eventos = $conexao->query("SELECT * FROM eventos");
                while($e = $eventos->fetch_assoc()){
                    echo "<option value='{$e['id']}'>
                    {$e['nome_evento']}
                    </option>";
                }
                ?>
            </select><br>

            <input type="number" name="valor_total" placeholder="Valor Total" required><br>
            <input type="number" name="valor_pago" placeholder="Valor Pago" required><br>

            <button type="submit" name="salvar">Salvar</button>

        </form>

    </div>

</div>
</html>
