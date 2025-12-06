<?php
session_start(); // Inicia a sessão

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    // Checa se está tentando acessar uma área restrita
        header("Location: index.php");
        exit();
    }
else {
    // Se o usuário já estiver logado, você pode personalizar o comportamento aqui
    $usuario = $_SESSION['usuario'];
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Lateral</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <div id="dashboard">
        <!-- Barra Lateral -->
        <div id="sidebar">
            <div class="sidebar-header">
                <h2>Dashboard</h2>
            </div>
            <ul>
                <li><a href="#"><i class="fas fa-home"></i><span>Início</span></a></li>
                <li><a href="#"><i class="fas fa-chart-line"></i><span>Relatórios</span></a></li>
                <li><a href="#"><i class="fas fa-envelope"></i><span>Mensagens</span></a></li>
                <li><a href="#"><i class="fas fa-bell"></i><span>Notificações</span></a></li>
                <li><a href="#"><i class="fas fa-cogs"></i><span>Configurações</span></a></li>
                <li><a href="#"><i class="fas fa-user"></i><span>Perfil</span></a></li>
            </ul>
        </div>

        <!-- Área de Conteúdo -->
        <div id="content">
            <header>
                <div class="header-left">
                    <button id="sidebarToggle"><i class="fas fa-bars"></i></button>
                    <h1>Bem-vindo ao Dashboard</h1>
                </div>
                <div class="header-right">
                    <button><i class="fas fa-user"></i></button>
                    <button><i class="fas fa-bell"></i></button>
                </div>
            </header>
            <div class="main-content">
                <div class="card">
                    <h3>Vendas Totais</h3>
                    <p>$ 1,250,000</p>
                </div>
                <div class="card">
                    <h3>Usuários Ativos</h3>
                    <p>1,200</p>
                </div>
                <div class="card">
                    <h3>Relatórios</h3>
                    <p>22 Novos Relatórios</p>
                </div>
            </div>
        </div>
    </div>
    <script src="js/dashboard.js"></script>
</body>
</html>
