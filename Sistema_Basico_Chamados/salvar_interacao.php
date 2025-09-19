<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $chamado_id = (int)$_POST['chamado_id'];
    $autor = $_POST['autor'];
    $mensagem = trim($_POST['mensagem']);
    $is_admin = $_POST['is_admin'] == '1';

    // Salva a nova mensagem, se houver
    if (!empty($mensagem)) {
        $stmt_insert = $conexao->prepare("INSERT INTO interacoes (chamado_id, autor, mensagem) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("iss", $chamado_id, $autor, $mensagem);
        $stmt_insert->execute();
        $stmt_insert->close();
    }
    
    // Se for o admin, atualiza o status e a data de fechamento
    if ($is_admin) {
        $novo_status = $_POST['novo_status'];
        
        // --- LÓGICA DE ATUALIZAÇÃO DO FECHAMENTO ---
        if ($novo_status == 'Fechado') {
            // Se o novo status é 'Fechado', define a data de fechamento para AGORA.
            $stmt_update = $conexao->prepare("UPDATE chamados SET status = ?, data_fechamento = NOW() WHERE id = ?");
        } else {
            // Se for qualquer outro status (reabrindo um chamado), limpa a data de fechamento.
            $stmt_update = $conexao->prepare("UPDATE chamados SET status = ?, data_fechamento = NULL WHERE id = ?");
        }
        
        $stmt_update->bind_param("si", $novo_status, $chamado_id);
        $stmt_update->execute();
        $stmt_update->close();

    } else {
        // Se for o usuário, apenas força a atualização da data de última modificação
        $conexao->query("UPDATE chamados SET data_ultima_atualizacao = NOW() WHERE id = " . $chamado_id);
    }

    $conexao->close();

    // Redireciona de volta para a página do chamado
    $redirect_url = "ver_chamado.php?id=" . $chamado_id;
    if ($is_admin) {
        $redirect_url .= "&admin=1";
    }
    header("Location: " . $redirect_url);
    exit();
}
?>