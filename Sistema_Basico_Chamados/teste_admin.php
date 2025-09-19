<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste Admin</title>
</head>
<body>
    <h1>Página de Envio (Admin)</h1>
    <button id="btnEnviar">Enviar Mensagem de Teste</button>
    <p id="status"></p>

    <script>
        document.getElementById('btnEnviar').addEventListener('click', async () => {
            document.getElementById('status').textContent = 'Enviando...';
            try {
                // Chama a API para escrever no arquivo de log
                await fetch('api_teste.php?acao=escrever');
                document.getElementById('status').textContent = 'Mensagem enviada com sucesso!';
            } catch (error) {
                document.getElementById('status').textContent = 'Erro ao enviar: ' + error;
            }
        });
    </script>
</body>
</html>