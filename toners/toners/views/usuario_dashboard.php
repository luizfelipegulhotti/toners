<?php
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
AuthController::verificarAutenticacao();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela Usuário</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <h1>Tela Usuário</h1>
            <div class="user-info">
                <span>Bem-vindo, <?php echo htmlspecialchars($_SESSION['user_nome']); ?></span>
                <a href="../logout.php" class="btn-logout">Sair</a>
            </div>
        </header>
        
        <main class="dashboard-content">
            <div class="welcome-message">
                <h2>Painel do Usuário</h2>
                <p>Você está logado como usuário do sistema.</p>
                <div class="info-box">
                    <strong>Tipo de usuário:</strong> Usuário<br>
                    <strong>Nome:</strong> <?php echo htmlspecialchars($_SESSION['user_nome']); ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>