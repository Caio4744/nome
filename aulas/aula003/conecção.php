<?php
$localhost = "localhost";
$usuario = "root";
$senhalocal = "";
$nomedb = "pessoas";


$mysqli = new mysqli($localhost,$usuario,$senhalocal,$nomedb);

if($mysqli->connect-errno){
    echo ("falha ao conectar" .$mysqli->connect-errno );
}
else{
    echo"conectado com sucesso ao banco";
}

?>