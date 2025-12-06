<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Swiper Exemplo</title>
  <!-- Link para o Swiper CSS -->
  <link rel="stylesheet" href="css/styles.css">

  <style>
    /* Container principal do Swiper */
    .swiper {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      position: relative;
    }

    /* Estilo para os slides */
    .swiper-slide {
      display: flex;
      justify-content: center;
      align-items: center;
    }

    /* Estilo das imagens no slider */
    .swiper-slide img {
      width: 100px;
      /* Largura da imagem */
      height: 100px;
      /* Altura da imagem */
      border-radius: 100%;
      /* Imagem circular */
      border: 2px solid #ccc;
      /* Borda ao redor da imagem */
      transition: transform 0.3s ease, border-color 0.3s ease;
      /* Transição suave */
    }

    /* Efeito de hover na imagem */
    .swiper-slide img:hover {
      transform: scale(1.1);
      /* Aumenta a imagem quando o mouse passa por cima */
      border-color: #e40000;
      /* Altera a cor da borda ao passar o mouse */
    }

    /* Paginação: bolinhas lado a lado */
    .swiper-pagination {
      display: flex;
      /* Garante alinhamento horizontal */
      justify-content: center;
      /* Centraliza as bolinhas */
      gap: 8px;
      /* Espaçamento entre as bolinhas */
    }

    /* Estilo das bolinhas de paginação */
    .swiper-pagination-bullet {
      width: 12px;
      /* Tamanho das bolinhas */
      height: 12px;
      background: #e40000;
      /* Cor padrão das bolinhas */
      border-radius: 50%;
      /* Torna as bolinhas redondas */
      transition: background 0.3s ease;
      /* Transição suave para mudanças */
    }

    .swiper-pagination-bullet-active {
      background: #e40000;
      /* Cor da bolinha ativa */
    }

    /* Botões de navegação (inicialmente ocultos) */
    .swiper-button-prev,
    .swiper-button-next {
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
      color: #e40000;
      /* Cor dos botões */
    }

    /* Exibe os botões ao passar o mouse sobre o slider */
    .swiper:hover .swiper-button-prev,
    .swiper:hover .swiper-button-next {
      opacity: 1;
      visibility: visible;
    }
  </style>
</head>
<body>

  <div class="swiper">
    <div class="swiper-wrapper">
      <!-- Slides -->
      <div class="swiper-slide">
        <a href="https://example.com/marca1" target="_blank">
          <img src="https://http2.mlstatic.com/D_NQ_NP_881393-MLB75616705863_042024-O.webp" alt="Marca 1">
        </a>
      </div>
      <div class="swiper-slide">
        <a href="https://example.com/marca2" target="_blank">
          <img src="https://http2.mlstatic.com/D_NQ_NP_881393-MLB75616705863_042024-O.webp" alt="Marca 2">
        </a>
      </div>
      <div class="swiper-slide">
        <a href="https://example.com/marca3" target="_blank">
          <img src="https://http2.mlstatic.com/D_NQ_NP_881393-MLB75616705863_042024-O.webp" alt="Marca 3">
        </a>
      </div>
      <div class="swiper-slide">
        <a href="https://example.com/marca4" target="_blank">
          <img src="https://http2.mlstatic.com/D_NQ_NP_881393-MLB75616705863_042024-O.webp" alt="Marca 4">
        </a>
      </div>
      <div class="swiper-slide">
        <a href="https://example.com/marca5" target="_blank">
          <img src="https://http2.mlstatic.com/D_NQ_NP_881393-MLB75616705863_042024-O.webp" alt="Marca 5">
        </a>
      </div>
      <div class="swiper-slide">
        <a href="https://example.com/marca6" target="_blank">
          <img src="https://http2.mlstatic.com/D_NQ_NP_881393-MLB75616705863_042024-O.webp" alt="Marca 6">
        </a>
      </div>
      <!-- Adicione mais slides conforme necessário -->
    </div>
    <!-- Setas de navegação -->
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
    <!-- Paginação -->
    <div class="pagination"></div>
    <div class="swiper-pagination swiper-pagination-bullets"><span class="swiper-pagination-bullet" tabindex="0"
        role="button" aria-label="Go to slide 1"></span><span class="swiper-pagination-bullet" tabindex="0"
        role="button" aria-label="Go to slide 2"></span><span class="swiper-pagination-bullet" tabindex="0"
        role="button" aria-label="Go to slide 3"></span><span
        class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0" role="button"
        aria-label="Go to slide 4" aria-current="true"></span><span class="swiper-pagination-bullet" tabindex="0"
        role="button" aria-label="Go to slide 5"></span><span class="swiper-pagination-bullet" tabindex="0"
        role="button" aria-label="Go to slide 6"></span>
  </div>

  <!-- Swiper JS -->
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
  <script>
    const swiper = new Swiper('.swiper', {
      slidesPerView: 5, // Exibe 5 slides por vez
      spaceBetween: 20, // Espaçamento entre os slides
      loop: true, // Loop infinito
      autoplay: {
        delay: 3000, // Autoplay a cada 3 segundos
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true, // Permite clicar nas bolinhas
      },
    });
  </script>

</body>

</html>