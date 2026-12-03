<?php
$c=new mysqli('localhost','root','','casa70');
if($c->connect_error){echo 'ERR:'.$c->connect_error; exit;}
$r=$c->query("SELECT id,nome_evento,data_evento,hora_evento,cliente_id,usuario_id FROM eventos ORDER BY data_evento DESC");
if(!$r){echo 'ERRQ:'.$c->error; exit;}
echo "Total eventos: ".$r->num_rows."\n\n";
echo "Mês/ano atual: ".date('m/Y')."\n\n";
while($row=$r->fetch_assoc()){
    echo $row['id']."|".$row['nome_evento']."|".$row['data_evento']."\n";
}
?>
