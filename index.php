<?php
session_start(); // Inicia a sessão

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    // Checa se está tentando acessar uma área restrita
     if(!isset($_GET['login'])) { 
        // Redireciona para a seção de login no index.php se não estiver logado
        header("Location: index.php?login=1");
        exit();
    }
} 
else {
    header( "Location: indexLogado.php");
}
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/styles.css">
    <title>Venda de Carros</title>
</head>

<body>
    <header>
        <nav class="nav-bar">
            <div class="logo">
                <a href="#"><img src="img/utilitarios/logo.png" alt=""></a>
            </div>
            <div class="nav-list">
                <ul class="nav nav-underline">
                    <li class="nav-item"><a class="nav-link active" href="#">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="carros.php">Carros</a></li>
                    <li class="nav-item"><a class="nav-link" href="motos.php">Motos</a></li>
                </ul>
            </div>

            <div class="login-button">
                <!-- Botões de login e cadastro -->
                <button id="abrindoModalLogin" class="login"><a href="#">Entrar</a></button>
                <button id="abrindoModalBtn" class="signin"><a href="#">Cadastre-se</a></button>
                <a class="favoritos" href="favoritos.php"><img src="img/utilitarios/fav.svg"></a>
            </div>

            <div class="mobile-menu-icon">
                <button onclick="menuShow()"><img src="img/utilitarios/menu_mobile_open.svg" class="icon"></button>
            </div>
        </nav>

        <!-- Menu mobile -->
        <div class="mobile-menu">
            <ul class="nav nav-underline">
                <li class="nav-item"><a class="nav-link active" href="#">Início</a></li>
                <li class="nav-item"><a class="nav-link" href="carros.php">Carros</a></li>
                <li class="nav-item"><a class="nav-link" href="motos.php">Motos</a></li>
            </ul>
            <div class="login-button">
                <button class="login"><a href="#">Entrar</a></button>
                <button class="signin"><a href="#">Cadastre-se</a></button>
            </div>
        </div>
    </header>

    <!-- Modal de Cadastro -->
    <div id="meuModalCadastro" class="modal">
        <div class="modal-content">
            <span class="close" id="fecharModalCadastroBtn">&times;</span>
            <h5>Cadastre-se aqui</h5>
            <form id="formCadastro">
                <input class="input1" id="CPF" name="CPF" placeholder="CPF" maxlength="11" required />
                <input class="input1" id="NomeUsuario" name="NomeUsuario" placeholder="Nome" required />
                <input class="input1" id="Estado" name="Estado" placeholder="UF" maxlength="2" required />
                <input class="input1" id="Telefone" name="Telefone" placeholder="Telefone" maxlength="11" required />
                <input class="input1" id="Email" name="Email" placeholder="E-mail" required />
                <div class="div-senha">
                    <input class="input2" type="password" id="Senha" name="Senha" placeholder="Cadastre sua senha" required />
                    <button id="toggleSenha" type="button" class="password-button">🙉</button>
                </div>
                <button type="submit" id="cadastrarUsuario" class="button-cadastrar">Cadastre-se</button>
                <p class="resultados" id="resultadoCadastro"></p>
            </form>
        </div>
    </div>

    <!-- Modal de Login -->
    <div id="meuModalLogin" class="modal">
        <div class="modal-content">
            <span class="close" id="fecharModalLoginBtn">&times;</span>
            <h5>Acesse sua conta</h5>
            <form id="formLogin">
                <input class="input1" id="EmailLogin" name="EmailLogin" placeholder="E-mail" required />
                <div class="div-senha">
                    <input class="input2" type="password" id="SenhaLogin" name="SenhaLogin" placeholder="Digite sua senha" required />
                    <button id="toggleSenhaLogin" type="button" class="password-button">🙉</button>
                </div>
                <button type="submit" class="button-cadastrar">Entrar</button>
                <p class="resultados" id="resultadoLogin"></p>
            </form>
        </div>
    </div>

    <div class="home-banner">
        <h1>Speedway.<br>Your next ride starts here!</h1><br>
        <a href=""><img src="img/banner/Revuelto.png" width="800px"></a>
    </div>

    <div class="container-pesquisa">
        <div class="conteudo-pesquisa">
            <div class="menu-pesquisa">
                <span class="menu-item actived" data-qa="Tabs_Cars" onclick="toggleTab('Cars')">
                    <h1>Comprar <span>carros</span></h1>
                </span>
                <span class="menu-item false" data-qa="Tabs_Bikes" onclick="toggleTab('Bikes')">
                    <h2>Comprar <span>motos</span></h2>
                </span>
                <a href="venda.php" class="menu-item-link">
                    <h2>Venda seu veículo</h2>
                </a>
            </div>
            <div class="barra-pesquisa">
                <input type="text" class="input-pesquisa" id="input-pesquisa" placeholder="Digite o nome do veículo">
                <a href="" class="button-pesquisa">Pesquisar</a>
            </div>
        </div>
    </div>

    <div class="destaques">
        <h2>Marcas em destaque</h2>
        <div class="swiper">
            <div class="swiper-wrapper">
                <!-- Slides -->
                <div class="swiper-slide">
                    <a href="https://example.com/marca1" target="_blank">
                        <img class="img-marcas" src="img/carros/marcas/chevrolet.png" alt="Marca 1">
                    </a>
                </div>
                <div class="swiper-slide">
                    <a href="https://example.com/marca2" target="_blank">
                        <img class="img-marcas" src="img/carros/marcas/ford.png" alt="Marca 2">
                    </a>
                </div>
                <div class="swiper-slide">
                    <a href="https://example.com/marca3" target="_blank">
                        <img class="img-marcas" src="img/carros/marcas/volkswagen.png" alt="Marca 3">
                    </a>
                </div>
                <div class="swiper-slide">
                    <a href="https://example.com/marca4" target="_blank">
                        <img class="img-marcas" src="img/carros/marcas/honda.png" alt="Marca 4">
                    </a>
                </div>
                <div class="swiper-slide">
                    <a href="https://example.com/marca5" target="_blank">
                        <img class="img-marcas" src="img/carros/marcas/nissan.png" alt="Marca 5">
                    </a>
                </div>
                <div class="swiper-slide">
                    <a href="https://example.com/marca6" target="_blank">
                        <img class="img-marcas" src="img/carros/marcas/bmw.png" alt="Marca 6">
                    </a>
                </div>
                <!-- Adicione mais slides conforme necessário -->
            </div>
            <!-- Setas de navegação -->
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            <!-- Paginação -->
            <div class="swiper-pagination swiper-pagination-bullets">
                <span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 1"></span>
                <span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 2"></span>
                <span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 3"></span>
                <span class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0" role="button"
                    aria-label="Go to slide 4" aria-current="true"></span>
                <span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 5"></span>
                <span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 6"></span>
            </div>
        </div>
    </div>

    <div class="classes">
        <h2>Categorias</h2>
        <div class="carousel-container">
            <div class="carousel">
                <!-- Cards do carrossel -->
                <div class="carousel-slide"><img src="img/carros/classes/Esportivos.png" alt=""></div>
                <div class="carousel-slide"><img src="img/carros/classes/hatches.png" alt=""></div>
                <div class="carousel-slide"><img src="img/carros/classes/Picapes.png" alt=""></div>
                <div class="carousel-slide"><img src="img/carros/classes/sedas.png" alt=""></div>
                <div class="carousel-slide"><img src="img/carros/classes/SUVs.png" alt=""></div>
                <div class="carousel-slide"><img src="img/carros/classes/Wagons.png" alt=""></div>
            </div>
        </div>
    </div>

    <div class="container-footer">
        <footer>
            <div class="conteudo-footer">
                <nav class="conteudo-footer-nav">
                    <div class="footer-box">
                        <div class="box-content">
                            <div class="box-title">
                                <p>Negócios</p>
                            </div>
                        </div>
                        <ul class="box-ul">
                            <li class="box-li"><a href="profile.php" class="box-link">
                                    <h2 class="box-link-title">Perfil do usuário</h2>
                                </a></li>
                            <li class="box-li"><a href="carros.php" class="box-link">
                                    <h2 class="box-link-title">Comprar carros</h2>
                                </a></li>
                            <li class="box-li"><a href="motos.php" class="box-link">
                                    <h2 class="box-link-title">Comprar motors</h2>
                                </a></li>
                            <li class="box-li"><a href="anuncios.php" class="box-link">
                                    <h2 class="box-link-title">Vendas</h2>
                                </a></li>
                        </ul>
                    </div>
                    <div class="footer-box">
                        <div class="box-content">
                            <div class="box-title">
                                <p>Categorias de carros</p>
                            </div>
                        </div>
                        <ul class="box-ul">
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">SUVs</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Sedãs</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Wagons</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Hatches</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Picapes</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Esportivos</h2>
                                </a></li>
                        </ul>
                    </div>
                    <div class="footer-box">
                        <div class="box-content">
                            <div class="box-title">
                                <p>Categorias de motos</p>
                            </div>
                        </div>
                        <ul class="box-ul">
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Street</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Custom</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Trail</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Naked</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Scooter</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Sport</h2>
                                </a></li>
                        </ul>
                    </div>
                    <div class="footer-box">
                        <div class="box-content">
                            <div class="box-title">
                                <p>Ajuda</p>
                            </div>
                        </div>
                        <ul class="box-ul">
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Login</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Cadastro</h2>
                                </a></li>
                            <li class="box-li"><a href="favoritos.php" class="box-link">
                                    <h2 class="box-link-title">Favoritos</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Suporte</h2>
                                </a></li>
                            <li class="box-li"><a href="" class="box-link">
                                    <h2 class="box-link-title">Termos de Uso e Política de privacidade</h2>
                                </a></li>
                        </ul>
                    </div>
                </nav>
            </div>
            <div class="footer-image">
                <img src="img/utilitarios/logo.png" alt="" width="200px" height="60px">
            </div>
            <p class="footer-direitos">© 2024-2024 Speedway Company CNPJ: 12.345.678/0000-99 Todos os direitos
                reservados.</p>
        </footer>
    </div>
    <script src="js/script.js"></script>
    <script src="js/user-acess.js"></script>
</body>
</html>
