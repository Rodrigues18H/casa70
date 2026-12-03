<?php

session_start();

require '../vendor/autoload.php';
include("../config/conexao.php");

use Dompdf\Dompdf;

$mes = isset($_GET['mes']) ? sprintf('%02d', intval($_GET['mes'])) : date('m');
$ano = isset($_GET['ano']) ? intval($_GET['ano']) : date('Y');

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

$dompdf = new Dompdf();

$sql = "
SELECT
    eventos.nome_evento,
    COALESCE(clientes.nome, 'Cliente removido') AS cliente,
    eventos.data_evento,
    eventos.hora_evento,
    eventos.status,
    usuarios.nome AS usuario,
    COALESCE(pagamentos.valor_pago, 0) AS valor_pago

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
ORDER BY eventos.data_evento ASC
";

$result = $conexao->query($sql);

 $html = "
<style>

    body{
        font-family: Arial, sans-serif;
    }

    h1{
        text-align:center;
    }

    h3{
        text-align:center;
        color:#666;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    th{
        background:#2c3e50;
        color:white;
        padding:10px;
    }

    td{
        padding:8px;
        border:1px solid #ddd;
    }

</style>

<h1>CASA 70</h1>

<h3>Relatório Mensal de Eventos - {$meses[$mes]} / {$ano}</h3>

<table>

<tr>
    <th>Evento</th>
    <th>Cliente</th>
    <th>Data</th>
    <th>Hora</th>
    <th>Status</th>
    <th>Responsável</th>
    <th>Pagamento</th>
</tr>
";

while($row = $result->fetch_assoc()){

    $html .= "

    <tr>

        <td>{$row['nome_evento']}</td>

        <td>{$row['cliente']}</td>

        <td>{$row['data_evento']}</td>

        <td>{$row['hora_evento']}</td>

        <td>{$row['status']}</td>

        <td>{$row['usuario']}</td>

        <td>{$row['valor_pago']} kz</td>

    </tr>

    ";
}

$totalEventos = $conexao->query("
SELECT COUNT(*) total
FROM eventos
WHERE (
        IF(LOCATE('/', data_evento) > 0,
            MONTH(STR_TO_DATE(data_evento, '%d/%m/%Y')),
            MONTH(data_evento)
        ) = '$mes'
    )
    AND (
        IF(LOCATE('/', data_evento) > 0,
            YEAR(STR_TO_DATE(data_evento, '%d/%m/%Y')),
            YEAR(data_evento)
        ) = '$ano'
    )
")->fetch_assoc();

$totalReceita = $conexao->query("
SELECT COALESCE(SUM(pagamentos.valor_pago),0) total
FROM eventos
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
")->fetch_assoc();

$html .= "
</table>

<br><br>

<h3>Resumo</h3>

<p>
<strong>Total de Eventos:</strong>
{$totalEventos['total']}
</p>

<p>
<strong>Receita Total:</strong>
{$totalReceita['total']} kz
</p>
";

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'landscape');

$dompdf->render();

$dompdf->stream(
    'relatorio_casa70.pdf',
    array("Attachment" => true)
);