<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "login_mapa";

$conexao = mysqli_connect($host,$usuario,$senha,$banco);

if(!$conexao){
    die("Erro na conexão");
}
?>