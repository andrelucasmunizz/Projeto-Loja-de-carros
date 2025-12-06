<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/styles.css">
    <title>Venda de Carros</title>
</head>

<body>
    <header>
        <nav class="nav-bar">

            <div class="logo"><a href="#"><img src="img/logo.png" alt=""></a></div>

            <div class="nav-list">
                <ul class="nav nav-underline">
                <li class="nav-item"><a class="nav-link" aria-current="page" href="index.php">Início</a></li>
                <li class="nav-item"><a class="nav-link" aria-current="page" href="carros.php">Carros</a></li>
                <li class="nav-item"><a class="nav-link" aria-current="page" href="motos.php">Motos</a></li>
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">Ajuda</a></li>
                </ul>
            </div>

            <div class="login-button">
                <button class="login"><a href="">Entrar</a></button>
                <button class="signin"><a href="">Cadastre-se</a></button>
            </div>


            <div class="mobile-menu-icon">
                <button onclick="menuShow()"><img src="img/menu_mobile_open.svg" class="icon"></button>
            </div>

        </nav>

        <div class="mobile-menu">
            <ul class="nav nav-underline">
                <li class="nav-item"><a class="nav-link" aria-current="page" href="index.php">Início</a></li>
                <li class="nav-item"><a class="nav-link" aria-current="page" href="carros.php">Carros</a></li>
                <li class="nav-item"><a class="nav-link" aria-current="page" href="motos.php">Motos</a></li>
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">Ajuda</a></li>
            </ul>
            <div class="login-button">
                <button class="login"><a href="">Entrar</a></button>
                <button class="signin"><a href="">Cadastre-se</a></button>
            </div>
        </div>

    </header>
    <script src="js/script.js"></script>
</body>

</html>