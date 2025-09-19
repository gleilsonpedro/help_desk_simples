<?php
// Configurações do Banco de Dados
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'nutic_chamados');

// Tenta conectar ao banco de dados
$conexao = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verifica a conexão
if($conexao->connect_error){
    die("ERRO FATAL NA CONEXÃO: " . $conexao->connect_error);
}

$conexao->set_charset("utf8mb4");
?>