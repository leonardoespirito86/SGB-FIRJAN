<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "biblioteca";

$conexao = new mysqli($host, $usuario, $senha, $banco);

if($conexao->connect_error){
    die("Erro de conexão: " . $conexao->connect_error);
}

// Garante suporte a acentos e caracteres especiais
$conexao->set_charset("utf8mb4");

?>
