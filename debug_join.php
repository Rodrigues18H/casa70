<?php
$c=new mysqli('localhost','root','','casa70');
if($c->connect_error){echo 'ERR:'.$c->connect_error; exit;}
echo "=== EVENTOS DE MAIO/2026 ===\n";
$r=$c->query("SELECT eventos.id,eventos.nome_evento,eventos.data_evento,eventos.cliente_id,eventos.usuario_id,clientes.nome AS cliente_nome,usuarios.nome AS usuario_nome FROM eventos LEFT JOIN clientes ON eventos.cliente_id=clientes.id LEFT JOIN usuarios ON eventos.usuario_id=usuarios.id WHERE MONTH(eventos.data_evento)='05' AND YEAR(eventos.data_evento)='2026' ORDER BY eventos.data_evento DESC");
if(!$r){echo 'ERRQ:'.$c->error; exit;}
echo "Total com LEFT JOIN: ".$r->num_rows."\n\n";
while($row=$r->fetch_assoc()){
    echo $row['id']."|".$row['nome_evento']."|".$row['data_evento']."|c_id:".$row['cliente_id']."|u_id:".$row['usuario_id']."|c_nome:".$row['cliente_nome']."|u_nome:".$row['usuario_nome']."\n";
}

echo "\n=== COM INNER JOIN (COMO ESTÁ AGORA) ===\n";
$r=$c->query("SELECT eventos.id,eventos.nome_evento,eventos.data_evento FROM eventos JOIN clientes ON eventos.cliente_id=clientes.id JOIN usuarios ON eventos.usuario_id=usuarios.id WHERE MONTH(eventos.data_evento)='05' AND YEAR(eventos.data_evento)='2026' ORDER BY eventos.data_evento DESC");
if(!$r){echo 'ERRQ:'.$c->error; exit;}
echo "Total com INNER JOIN: ".$r->num_rows."\n\n";
while($row=$r->fetch_assoc()){
    echo $row['id']."|".$row['nome_evento']."|".$row['data_evento']."\n";
}
?>
