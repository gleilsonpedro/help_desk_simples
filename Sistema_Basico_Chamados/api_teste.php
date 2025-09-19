<?php
header('Content-Type: application/json');

$arquivoLog = 'teste_log.txt';
$acao = isset($_GET['acao']) ? $_GET['acao'] : '';

if ($acao === 'escrever') {
    // Escreve uma mensagem de teste no arquivo
    file_put_contents($arquivoLog, 'Olá Mundo! Teste às ' . date('H:i:s'));
    echo json_encode(['status' => 'ok']);
    exit();
}

if ($acao === 'ler') {
    // Lê o conteúdo do arquivo e envia para o navegador
    $conteudo = '';
    if (file_exists($arquivoLog)) {
        $conteudo = file_get_contents($arquivoLog);
    }
    echo json_encode(['mensagem' => $conteudo]);
    exit();
}
?>