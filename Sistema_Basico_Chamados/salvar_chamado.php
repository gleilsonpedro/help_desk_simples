<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['usuario_logado'])) {
    
    $usuario_login = $_SESSION['usuario_logado'];
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $anexo_path = NULL;
    $ip_cliente = $_SERVER['REMOTE_ADDR'];
    $hostname = gethostbyaddr($ip_cliente);

    if (empty($titulo) || empty($descricao)) {
        die("Erro: Título e descrição são obrigatórios.");
    }

    if (isset($_FILES['anexo']) && $_FILES['anexo']['error'] == 0) {
        $upload_dir = 'uploads/';
        $file_name = time() . '_' . basename($_FILES['anexo']['name']);
        $target_file = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES['anexo']['tmp_name'], $target_file)) {
            $anexo_path = $target_file;
        }
    }

    $sql = "INSERT INTO chamados (usuario_login, hostname, titulo, descricao, anexo_path, data_ultima_atualizacao) VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = $conexao->prepare($sql);
    if($stmt === false) { die("Erro ao preparar a query: " . $conexao->error); }
    $stmt->bind_param("sssss", $usuario_login, $hostname, $titulo, $descricao, $anexo_path);

    if ($stmt->execute()) {
        header("Location: painel_usuario.php");
        exit();
    } else {
        echo "Erro ao criar o chamado: " . $stmt->error;
    }
    $stmt->close();
    $conexao->close();
} else {
    header("Location: index.php");
    exit();
}
?>