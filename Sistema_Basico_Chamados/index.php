<?php
session_start();
if (isset($_GET['usuario'])) {
    $_SESSION['usuario_logado'] = htmlspecialchars(strip_tags($_GET['usuario']));
    header("Location: painel_usuario.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bem-vindo ao Suporte NUTIC-SVO</title>
    <link rel="stylesheet" href="css/style.css?v=3.0">
    <script>
        function getWindowsUser() {
            try {
                var WshShell = new ActiveXObject("WScript.Shell");
                return WshShell.ExpandEnvironmentStrings("%USERNAME%");
            } catch (e) {
                return prompt("Não foi possível detectar seu usuário de rede. Por favor, digite seu nome de usuário:", "usuario.login");
            }
        }
        function proceedToPanel() {
            const user = getWindowsUser();
            if (user && user.trim() !== "") {
                document.getElementById('username-display').innerText = user;
                document.getElementById('welcome-screen').style.display = 'block';
                document.getElementById('continue-btn').href = 'index.php?usuario=' + encodeURIComponent(user);
            } else {
                alert("O nome de usuário não pôde ser obtido. Recarregue a página e tente novamente.");
            }
        }
        window.onload = proceedToPanel;
    </script>
</head>
<body>
    <div class="welcome-container" id="welcome-screen" style="display: none;">
        <h1>Bem-vindo, <span id="username-display"></span>!</h1>
        <p>Este é o portal de chamados do NUTIC-SVO.</p>
        <a href="#" id="continue-btn" class="button">Deseja Continuar?</a>
    </div>
</body>
</html>