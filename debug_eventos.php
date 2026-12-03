<?php
$c=new mysqli('localhost','root','','casa70');
if($c->connect_error){echo 'ERR:'.$c->connect_error; exit;}
$ids=[1,5,8,10,11];
foreach($ids as $i){
    $r=$c->query("SELECT nome FROM clientes WHERE id=$i");
    if($r && $row=$r->fetch_assoc()){
        echo "C:$i|{$row['nome']}\n";
    } else {
        echo "C:$i|NOTFOUND\n";
    }
    $r=$c->query("SELECT nome FROM usuarios WHERE id=$i");
    if($r && $row=$r->fetch_assoc()){
        echo "U:$i|{$row['nome']}\n";
    } else {
        echo "U:$i|NOTFOUND\n";
    }
}
?>
