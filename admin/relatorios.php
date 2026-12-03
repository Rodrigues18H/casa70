<?php

    session_start();

    include("../config/conexao.php");

    $mes = isset($_GET['mes']) ? $_GET['mes'] : date('m');
    $ano = isset($_GET['ano']) ? $_GET['ano'] : date('Y');

    $sql = "SELECT eventos.*,
    COALESCE(clientes.nome, 'Cliente removido') AS nome,
    COALESCE(usuarios.nome, 'Usuário removido') AS usuario_nome,
    COALESCE(SUM(pagamentos.valor_pago), 0) AS valor_pago

    FROM eventos

    LEFT JOIN clientes
    ON eventos.cliente_id = clientes.id

    LEFT JOIN usuarios
    ON eventos.usuario_id = usuarios.id

    LEFT JOIN pagamentos
    ON pagamentos.evento_id = eventos.id

    WHERE (
        IF(LOCATE('/', eventos.data_evento) > 0,
            MONTH(STR_TO_DATE(eventos.data_evento, '%d/%m/%Y')),
            MONTH(eventos.data_evento)
        ) = '$mes'
    )
    AND (
        IF(LOCATE('/', eventos.data_evento) > 0,
            YEAR(STR_TO_DATE(eventos.data_evento, '%d/%m/%Y')),
            YEAR(eventos.data_evento)
        ) = '$ano'
    )

    GROUP BY eventos.id
    ORDER BY eventos.data_evento ASC";

    $result = $conexao->query($sql);
    if (!$result) {
        die('Erro na consulta de relatório: ' . $conexao->error);
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/relatorios.css">
    <title>Relatórios - casa 70</title>
</head>
<body>
    <div class="relatorio">

        <h1>Casa 70</h1>
        <h2>Relatório Mensal</h2>
        
        <form method="GET" class="form-filtro">
            <div class="form-linha">
                <label for="mes">Mês:</label>
                <select name="mes" id="mes">
                <?php
                $meses = array(
                    '01' => 'Janeiro',
                    '02' => 'Fevereiro', 
                    '03' => 'Março',
                    '04' => 'Abril',
                    '05' => 'Maio',
                    '06' => 'Junho',
                    '07' => 'Julho',
                    '08' => 'Agosto',
                    '09' => 'Setembro',
                    '10' => 'Outubro',
                    '11' => 'Novembro',
                    '12' => 'Dezembro'
                );
                foreach($meses as $numero => $nome) {
                    $selected = ($mes == $numero) ? 'selected' : '';
                    echo "<option value='$numero' $selected>$nome</option>";
                }
                ?>
            </select>
            
                <label for="ano">Ano:</label>
                <input type="number" name="ano" id="ano" value="<?php echo $ano; ?>" min="2020" max="<?php echo date('Y') + 5; ?>">

                <button type="submit" class="filtrar">
                    Filtrar
                </button>
            </div>
        </form>

        <p>
            Mês:
            <?php echo sprintf('%02d', $mes).'/'.($ano); ?>
        </p>

        <button onclick="window.print()"
                class="btn-print">
            Imprimir Relatório
        </button>

        <button class="btn-print">
            <a href="gerar_pdf.php?mes=<?php echo $mes; ?>&ano=<?php echo $ano; ?>" class="btn-pdf">
                <i class="fa fa-file-pdf"></i>
                Baixar PDF
            </a>
        </button>
        
        <button class="btn-back">
            <a href="dashboard.php">
                <i class="fa fa-arrow-left"></i>
                Voltar para Dashboard
            </a>
        </button>

        <div class="table-responsive">
        <table>
            <tr>
                <th>Nome do Evento</th>
                <th>Cliente</th>
                <th>Data do evento</th>
                <th>Hora do evento</th>
                <th>Status</th>
                <th>Pagamento Efetuado</th>
                <th>Responsável pelo Cadastro</th>
            </tr>

            <?php if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) { ?>

            <tr>
                <td>
                    <?php echo $row['nome_evento']; ?>
                </td>
                <td>
                    <?php echo $row['nome']; ?>
                </td>
                <td>
                    <?php echo $row['data_evento']; ?>
                </td>
                <td>
                    <?php echo $row['hora_evento']; ?>
                </td>
                <td>
                    <?php echo $row['status']; ?>
                </td>
                <td>
                    <?php echo number_format($row['valor_pago'], 2, ',', '.'); ?> kz
                </td>
                <td>
                    <?php echo $row['usuario_nome']; ?>
                </td>
            </tr>

            <?php }
            } else { ?>
            <tr>
                <td colspan="7" style="text-align:center; padding:20px; color:#555;">
                    Nenhum evento encontrado para este mês/ano.
                </td>
            </tr>
            <?php } ?>
        </table>
        </div>

    </div>
</body>
</html>