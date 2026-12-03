<?php

    session_start();

    if(!isset($_SESSION['usuario'])){
        header("Location: login.php");
        exit();
    }

    include("../config/conexao.php");

    $sql = "
    SELECT
        eventos_site.*,
        eventos.nome_evento

    FROM eventos_site

    JOIN eventos
    ON eventos_site.evento_id = eventos.id

    ORDER BY eventos_site.id DESC
    ";

    $publicacoes = $conexao->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/eventos_sit.css">
    <link rel="stylesheet" href="../css/dashboarde.css">
    <title>Eventos do site</title>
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
            <div class="topo-pagina">
                <div>
                    <h2>Publicações do Site</h2>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button id="abrirModal" class="btn-novo">
                        <i class="fa fa-plus"></i>
                        Nova Publicação
                    </button>
                    <button onclick="window.open('../index.php', '_blank')" class="btn-novo">
                        <i class="fa fa-eye"></i>
                        Ver site
                    </button>
                </div>
            </div>

            <div class="barra-pesquisa">
                <input type="text" id="pesquisa" placeholder="Pesquisar publicação...">
            </div>

            <div class="clientes-container">

                <?php while($pub = $publicacoes->fetch_assoc()){ ?>

                    <div class="cliente-card publicacao-card"
                    data-nome="<?php echo strtolower($pub['nome_evento']); ?>">

                        <img src="../<?php echo $pub['imagem']; ?>" class="imagem-publicacao">

                        <div class="cliente-topo">
                            <span class="badge">

                                <?php
                                echo $pub['publicado']
                                ? "Publicado"
                                : "Oculto";
                                ?>

                            </span>
                        </div>

                        <h3>
                            <?php echo $pub['nome_evento']; ?>
                        </h3>

                        <p>
                            <?php
                            echo substr(
                                $pub['descricao'],
                                0,
                                100
                            );
                            ?>
                            ...
                        </p>

                        <div class="acoes">
                            <button
                                class="btn-editar"
                                data-id="<?php echo $pub['id']; ?>"
                                data-evento="<?php echo $pub['evento_id']; ?>"
                                data-descricao="<?php echo htmlspecialchars($pub['descricao']); ?>"
                                data-publicado="<?php echo $pub['publicado']; ?>"
                                data-imagem="<?php echo $pub['imagem']; ?>"
                            >
                                <i class="fa fa-edit"></i>
                            </button>

                            <button
                                class="btn-excluir"
                                data-id="<?php echo $pub['id']; ?>"
                                data-evento="<?php echo $pub['nome_evento']; ?>"
                            >
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>

                    </div>

                <?php } ?>

            </div>
        </div>
    </div>

    <div id="modalCadastro" class="modal">
        <div class="modal-content">
            <span class="fechar">&times;</span>
            <h2>Nova Publicação</h2>
            <form action="salvar_publicacao.php" method="POST" enctype="multipart/form-data">

                <select name="evento_id" required>
                    <option value="">
                        Selecione o Evento
                    </option>

                    <?php
                        $eventos = $conexao->query( "SELECT id,nome_evento FROM eventos");

                        while($evento = $eventos->fetch_assoc()){
                            echo " <option value='{$evento['id']}'>

                            {$evento['nome_evento']}

                            </option>";
                        }
                    ?>
                </select>

                <textarea name="descricao" required></textarea>

                <input type="file" name="imagem" required>

                <select name="publicado">
                    <option value="1">
                        Publicado
                    </option>

                    <option value="0">
                        Oculto
                    </option>
                </select>

                <button type="submit">
                    Guardar
                </button>
            </form>
        </div>
    </div>

    <div id="modalEditar" class="modal">

        <div class="modal-content">

            <span class="fechar-editar">&times;</span>

            <h2>Editar Publicação</h2>

            <form action="editar_publicacao.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" id="edit_id">

                <select name="evento_id" id="edit_evento" required>

                    <?php

                    $eventos = $conexao->query("SELECT id,nome_evento FROM eventos");

                    while(
                        $evento =
                        $eventos->fetch_assoc()
                    ){

                        echo "
                        <option
                        value='{$evento['id']}'>

                        {$evento['nome_evento']}

                        </option>";
                    }

                    ?>
                </select>

                <textarea name="descricao" id="edit_descricao" required></textarea>

                <img id="previewImagem"
                style="
                width:100%;
                max-height:200px;
                object-fit:cover;
                margin:10px 0;
                ">

                <input type="file" name="imagem">

                <select name="publicado" id="edit_publicado">
                    <option value="1">
                        Publicado
                    </option>

                    <option value="0">
                        Oculto
                    </option>
                </select>

                <button type="submit">
                    Atualizar
                </button>

            </form>
        </div>

    </div>

    <div id="modalExcluir" class="modal">

        <div class="modal-content">

            <span class="fechar-excluir">&times;</span>

            <h2>Excluir Publicação</h2>

            <p>

                Tem certeza que deseja excluir a publicação:

                <strong id="nomePublicacao"></strong> ?

            </p>

            <form
            action="excluir_publicacao.php"
            method="POST">

                <input
                type="hidden"
                name="id"
                id="excluir_id">

                <button
                type="submit"
                class="btn-excluir-confirmar">

                    Excluir

                </button>

            </form>

        </div>

    </div>

    <script>

        const modal = document.getElementById( "modalCadastro");
        const abrir = document.getElementById("abrirModal");
        const fechar = document.querySelector(".fechar");

        abrir.onclick = function(){
            modal.style.display = "flex";
        }

        fechar.onclick = function(){
            modal.style.display = "none";
        }

        window.onclick = function(event){

            if(event.target == modal){

                modal.style.display =
                "none";

            }

        }

    </script>

    <script>

        const modalEditar =
        document.getElementById(
            "modalEditar"
        );

        const fecharEditar =
        document.querySelector(
            ".fechar-editar"
        );

        document
        .querySelectorAll(".btn-editar")
        .forEach(botao => {

            botao.addEventListener(
            "click",

            function(){

                document
                .getElementById("edit_id")
                .value =
                this.dataset.id;

                document
                .getElementById("edit_evento")
                .value =
                this.dataset.evento;

                document
                .getElementById("edit_descricao")
                .value =
                this.dataset.descricao;

                document
                .getElementById("edit_publicado")
                .value =
                this.dataset.publicado;

                document
                .getElementById("previewImagem")
                .src =
                "../" +
                this.dataset.imagem;

                modalEditar
                .style.display =
                "flex";

            });

        });

        fecharEditar.onclick =
        function(){

            modalEditar
            .style.display =
            "none";

        }

    </script>

    <script>

        const modalExcluir =
        document.getElementById(
            "modalExcluir"
        );

        const fecharExcluir =
        document.querySelector(
            ".fechar-excluir"
        );

        document
        .querySelectorAll(".btn-excluir")
        .forEach(botao => {

            botao.addEventListener(
            "click",

            function(){

                document
                .getElementById(
                    "excluir_id"
                ).value =
                this.dataset.id;

                document
                .getElementById(
                    "nomePublicacao"
                ).innerText =
                this.dataset.evento;

                modalExcluir
                .style.display =
                "flex";

            });

        });

        fecharExcluir.onclick =
        function(){

            modalExcluir
            .style.display =
            "none";

        }

    </script>
    
    <script>

        const pesquisa =
        document.getElementById(
            "pesquisa"
        );

        pesquisa.addEventListener(
        "keyup",

        function(){

            let valor =
            this.value.toLowerCase();

            document
            .querySelectorAll(
                ".publicacao-card"
            )
            .forEach(card => {

                let nome =
                card.dataset.nome;

                if(
                    nome.includes(valor)
                ){

                    card.style.display =
                    "block";

                }
                else{

                    card.style.display =
                    "none";

                }

            });

        });

    </script>
    
    <script src="../js/sidebar-toggle.js"></script>
    <script src="../js/menu-active.js"></script>
</body>
</html>