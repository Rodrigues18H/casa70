<?php

    session_start();
    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit();
    }
    include ("../config/conexao.php");

    //total de clientes que a casa70 tem 
    $total_clientes = $conexao->query("SELECT COUNT(*) as total FROM clientes");
    $clientes = $total_clientes->fetch_assoc();

    //total de eventos que a casa70 tem 
    $total_eventos = $conexao->query("SELECT COUNT(*) as total FROM eventos");
    $eventos = $total_eventos->fetch_assoc();

    //total de receitas que casa70 tem
    $total_receita = $conexao->query("SELECT SUM(valor_pago) as total FROM pagamentos");
    $receita = $total_receita->fetch_assoc(); 

    // próximos eventos
    $proximos = $conexao->query("SELECT nome_evento, tipo_evento, data_evento, hora_evento FROM eventos WHERE data_evento >= CURDATE() ORDER BY data_evento ASC, hora_evento ASC LIMIT 5");

    // eventos confirmados
    $res1 = $conexao->query("SELECT COUNT(*) as total FROM eventos WHERE status='Confirmado'");
    $confirmados = $res1->fetch_assoc()['total'];

    // eventos pendentes
    $res2 = $conexao->query("SELECT COUNT(*) as total FROM eventos WHERE status='Pendente'");
    $pendentes = $res2->fetch_assoc()['total'];
?>


<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <link rel="stylesheet" href="../css/cards_dashboarde.css">
        <link rel="stylesheet" href="../css/dashboarde.css">
        <title>Dashboard - casa70</title>
    </head>
    <body>
        <!-- Area do meu cabeçalho e menu -->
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

            <!-- CONTEÚDO PRINCIPAL -->
            <div class="content">
                <div>
                    <h2>
                        Bem-Vindo, <?php echo $_SESSION['usuario']; ?>
                    </h2>
                    <p>
                        Visão geral do sistema de gestão da Casa 70. Acompanhe os principais indicadores e próximos eventos cadastrados.
                    </p>
                </div>

                
                <div class="cards-dashboard">

                    <div class="card">
                        <div class="card-info">
                            <p>Eventos Confirmados</p>
                            <h2><?php echo $confirmados; ?></h2>
                        </div>
                        <div class="card-icon green">
                            <i class="fa fa-check"></i>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-info">
                            <p>Eventos Pendentes</p>
                            <h2><?php echo $pendentes; ?></h2>
                        </div>
                        <div class="card-icon orange">
                            <i class="fa fa-clock"></i>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-info">
                            <p>Total de Clientes</p>
                            <h2><?php echo $clientes['total']; ?></h2>
                        </div>
                        <div class="card-icon blue">
                            <i class="fa fa-users"></i>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-info">
                            <p>Receita Confirmada</p>
                            <h2><?php echo number_format((float)($receita['total'] ?? 0), 2, ',', '.'); ?> Kz</h2>
                        </div>
                        <div class="card-icon purple">
                            <i class="fa fa-dollar-sign"></i>
                        </div>
                    </div>

                </div>

                <h2>Gráfico de Eventos</h2>
                <canvas id="graficoEventos"></canvas>
                <?php
                    $dados = $conexao->query("
                        SELECT tipo_evento, COUNT(*) as total 
                        FROM eventos 
                        GROUP BY tipo_evento
                    ");

                    $labels = [];
                    $valores = [];

                    while($d = $dados->fetch_assoc()){
                        $labels[] = $d['tipo_evento'];
                        $valores[] = $d['total'];
                    }
                ?> 

                <h2>Próximos Eventos</h2>
                <div class="table-responsive">
                <table class="tabela-eventos">
                    <tr>
                        <th>Nome do Evento</th>
                        <th>Tipo</th>
                        <th>Data</th>
                        <th>Hora</th>
                    </tr>

                    <?php
                        if ($proximos->num_rows > 0) {
                            while($row = $proximos->fetch_assoc()){
                                $nome = !empty($row['nome_evento']) ? $row['nome_evento'] : '-';
                                $tipo = !empty($row['tipo_evento']) ? $row['tipo_evento'] : '-';
                                $data = !empty($row['data_evento']) ? $row['data_evento'] : '-';
                                $hora = !empty($row['hora_evento']) ? $row['hora_evento'] : '-';

                                echo "<tr class='linha-evento'>
                                    <td>{$nome}</td>
                                    <td>{$tipo}</td>
                                    <td>{$data}</td>
                                    <td>{$hora}</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr class='linha-evento'>
                                <td colspan='4'>Nenhum evento futuro cadastrado.</td>
                            </tr>";
                        }
                    ?>
                </table>
                </div>
            </div>
        </div>

        <script>
            var ctx = document.getElementById('graficoEventos');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($labels); ?>,
                    datasets: [{
                        label: 'Eventos por Tipo',
                        data: <?php echo json_encode($valores); ?>
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        </script>
        <script src="../js/sidebar-toggle.js"></script>
        <script src="../js/menu-active.js"></script>
    </body>
</html>
