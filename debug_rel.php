<?php
$c=new mysqli('localhost','root','','casa70');
if($c->connect_error){echo 'ERR:'.$c->connect_error; exit;}
$mes=date('m');
$ano=date('Y');
$sql="SELECT eventos.*, clientes.nome, usuarios.nome AS usuario_nome FROM eventos JOIN clientes ON eventos.cliente_id=clientes.id JOIN usuarios ON eventos.usuario_id=usuarios.id WHERE MONTH(data_evento)='$mes' AND YEAR(data_evento)='$ano' ORDER BY data_evento ASC";
$r=$c->query($sql);
if(!$r){echo 'ERRQ:'.$c->error; exit;}
echo 'COUNT:'.$r->num_rows."\n";
while($row=$r->fetch_assoc()){
    echo $row['id'].'|'.$row['nome_evento'].'|'.$row['data_evento'].'|'.$row['cliente_id'].'|'.$row['usuario_id'].'|'.$row['nome'].'|'.$row['usuario_nome']."\n";
}
?>
