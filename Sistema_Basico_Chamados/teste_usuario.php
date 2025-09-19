<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste Usuário</title>
</head>
<body>
    <h1>Página de Recebimento (Usuário)</h1>
    <p>Aguardando mensagem...</p>
    <div id="mensagem" style="font-size: 2em; font-weight: bold; color: green;"></div>

    <script>
        const divMensagem = document.getElementById('mensagem');

        async function verificarMensagem() {
            try {
                // Chama a API para ler o arquivo de log
                const response = await fetch(`api_teste.php?acao=ler&t=${Date.now()}`);
                const data = await response.json();

                // Se houver mensagem, exibe na tela
                if (data.mensagem) {
                    divMensagem.textContent = data.mensagem;
                }
            } catch (error) {
                console.error('Erro ao verificar mensagem:', error);
            }
        }

        // Verifica a cada 3 segundos
        setInterval(verificarMensagem, 3000);
    </script>
</body>
</html>