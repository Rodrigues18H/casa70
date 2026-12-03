<?php
    session_start();
    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit();
    }
    include("../config/conexao.php");

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <link rel="stylesheet" href="../css/dashboarde.css">
    <title>Calendário - casa 70</title>
    <style>
        #calendar {
            margin-top: 20px;
            background: white;
            padding: 10px;
            border-radius: 10px;
            width: 100%;
            box-sizing: border-box;
            overflow: hidden;
        }
        
        .fc {
            width: 100%;
        }
        .fc .fc-daygrid-day-frame {
            min-height: 80px;
        }
        /* Estilos para cartão de evento (hora em cima, título em baixo) */
        .fc .fc-daygrid-event {
            padding: 4px !important;
        }

        .event-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            background: #2b149f9b; /* vinho fusco */
            color: #ffffff;
            padding: 6px 8px;
            border-radius: 6px;
            min-width: 60px;
            max-width: 160px;
            box-sizing: border-box;
        }

        .event-card .time-badge {
            font-size: 12px;
            font-weight: 700;
            background: rgba(255,255,255,0.08);
            color: #fff;
            padding: 2px 6px;
            border-radius: 4px;
            min-width: 40px;
            text-align: center;
        }

        .event-card .event-title {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 13px;
            line-height: 1.1;
            width: 100%;
        }

        @media (max-width: 768px) {
            .fc .fc-daygrid-day-frame {
                min-height: 100px;
            }
            .fc .fc-daygrid-day-number {
                font-size: 12px;
            }
            .event-card {
                padding: 3px 4px;
                min-width: auto;
            }
            .event-card .time-badge {
                font-size: 9px;
                padding: 1px 4px;
                min-width: auto;
            }
            .event-card .event-title {
                font-size: 10px;
            }
        }

        @media (max-width: 480px) {
            .fc .fc-daygrid-day-frame {
                min-height: 80px;
            }
            .fc .fc-toolbar-title {
                font-size: 14px !important;
            }
            .fc .fc-button {
                font-size: 11px !important;
                padding: 4px 6px !important;
            }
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
            <div id="calendar"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var calendarEl = document.getElementById('calendar');

            // Obter eventos do servidor como JSON seguro
            var events = <?php
                $sql = "SELECT * FROM eventos";
                $result = $conexao->query($sql);
                $arr = array();
                while($row = $result->fetch_assoc()){
                    $start = $row['data_evento'];
                    // se houver hora_evento, concatene para ISO datetime
                    if(!empty($row['hora_evento'])){
                        // normalize hora (assume formato HH:MM ou HH:MM:SS)
                        $hora = $row['hora_evento'];
                        // se hora tiver apenas HH:MM, adicione :00
                        if(strlen($hora) == 5) $hora = $hora.":00";
                        $start = $start."T".$hora;
                    }
                    $arr[] = array(
                        'title' => $row['nome_evento'],
                        'start' => $start,
                        'time' => isset($row['hora_evento']) ? $row['hora_evento'] : ''
                    );
                }
                echo json_encode($arr);
            ?>;

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 'auto',
                events: events,
                eventContent: function(arg) {
                    var time = arg.event.extendedProps.time || '';
                    // formatar hora curta (HH:MM) se vier com segundos
                    if(time && time.length >= 5) time = time.slice(0,5);
                    // escape simples do título para atributo title
                    var safeTitle = String(arg.event.title).replace(/"/g, '&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
                    var html = '<div class="event-card">' +
                                (time ? '<div class="time-badge">'+time+'</div>' : '') +
                                '<div class="event-title" title="'+safeTitle+'">'+arg.event.title+'</div>' +
                                '</div>';
                    return { html: html };
                }
            });

            calendar.render();
        });
    </script>
    <script src="../js/sidebar-toggle.js"></script>
    <script src="../js/menu-active.js"></script>
</body>
</html>