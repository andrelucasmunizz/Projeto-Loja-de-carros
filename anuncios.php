<?php
session_start(); // Inicia a sessão

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
  // Checa se está tentando acessar uma área restrita
  header("Location: index.php");
  exit();
} else {
  // Se o usuário já estiver logado, você pode personalizar o comportamento aqui
  $usuario = $_SESSION['usuario'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <script type="text/javascript" src="js/dashboard.js" defer></script>
</head>

<body>
  <nav id="sidebar">
    <ul>
      <li>
        <!-- Exibe o nome do usuário aqui -->
        <span class="logo">Olá, <?php echo htmlspecialchars($usuario['NomeUsuario']); ?></span>
        <button onclick=toggleSidebar() id="toggle-btn">
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
            <path
              d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z" />
          </svg>
        </button>
      </li>
      <div class="divisor"></div>
      <div class="dashboard-options">
        <div class="options">
          <li>
            <a href="profile.php">

              <div class="icons">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                  fill="#e8eaed">
                  <path
                    d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-240v-32q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v32q0 33-23.5 56.5T720-160H240q-33 0-56.5-23.5T160-240Zm80 0h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z" />
                </svg>
              </div>
              <span>Perfil</span>
            </a>
          </li>
          <button onclick=toggleSubMenu(this) class="dropdown-btn-active">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
              <path
                d="M240-200h120v-200q0-17 11.5-28.5T400-440h160q17 0 28.5 11.5T600-400v200h120v-360L480-740 240-560v360Zm-80 0v-360q0-19 8.5-36t23.5-28l240-180q21-16 48-16t48 16l240 180q15 11 23.5 28t8.5 36v360q0 33-23.5 56.5T720-120H560q-17 0-28.5-11.5T520-160v-200h-80v200q0 17-11.5 28.5T400-120H240q-33 0-56.5-23.5T160-200Zm320-270Z" />
            </svg>
            <span>Garagem</span>
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
              <path
                d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
            </svg>
          </button>
          <ul class="sub-menu">
            <div>
              <li class="active"><a href="anuncios.php">Meus anúncios</a></li>
              <li><a href="carsell.php">Vender meu carro</a></li>
              <li><a href="bikesell.php">Vender minha moto</a></li>
            </div>
          </ul>
          </li>
          <li>
            <a href="favoritos.php">
              <svg width="24px" height="24px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg"
                stroke="#000000" stroke-width="0.00024000000000000003" transform="matrix(-1, 0, 0, 1, 0, 0)">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#fff5f5"
                  stroke-width="0.384">
                  <path
                    d="M8.96173 18.9109L9.42605 18.3219L8.96173 18.9109ZM12 5.50063L11.4596 6.02073C11.601 6.16763 11.7961 6.25063 12 6.25063C12.2039 6.25063 12.399 6.16763 12.5404 6.02073L12 5.50063ZM15.0383 18.9109L15.5026 19.4999L15.0383 18.9109ZM9.42605 18.3219C7.91039 17.1271 6.25307 15.9603 4.93829 14.4798C3.64922 13.0282 2.75 11.3345 2.75 9.1371H1.25C1.25 11.8026 2.3605 13.8361 3.81672 15.4758C5.24723 17.0866 7.07077 18.3752 8.49742 19.4999L9.42605 18.3219ZM2.75 9.1371C2.75 6.98623 3.96537 5.18252 5.62436 4.42419C7.23607 3.68748 9.40166 3.88258 11.4596 6.02073L12.5404 4.98053C10.0985 2.44352 7.26409 2.02539 5.00076 3.05996C2.78471 4.07292 1.25 6.42503 1.25 9.1371H2.75ZM8.49742 19.4999C9.00965 19.9037 9.55954 20.3343 10.1168 20.6599C10.6739 20.9854 11.3096 21.25 12 21.25V19.75C11.6904 19.75 11.3261 19.6293 10.8736 19.3648C10.4213 19.1005 9.95208 18.7366 9.42605 18.3219L8.49742 19.4999ZM15.5026 19.4999C16.9292 18.3752 18.7528 17.0866 20.1833 15.4758C21.6395 13.8361 22.75 11.8026 22.75 9.1371H21.25C21.25 11.3345 20.3508 13.0282 19.0617 14.4798C17.7469 15.9603 16.0896 17.1271 14.574 18.3219L15.5026 19.4999ZM22.75 9.1371C22.75 6.42503 21.2153 4.07292 18.9992 3.05996C16.7359 2.02539 13.9015 2.44352 11.4596 4.98053L12.5404 6.02073C14.5983 3.88258 16.7639 3.68748 18.3756 4.42419C20.0346 5.18252 21.25 6.98623 21.25 9.1371H22.75ZM14.574 18.3219C14.0479 18.7366 13.5787 19.1005 13.1264 19.3648C12.6739 19.6293 12.3096 19.75 12 19.75V21.25C12.6904 21.25 13.3261 20.9854 13.8832 20.6599C14.4405 20.3343 14.9903 19.9037 15.5026 19.4999L14.574 18.3219Z"
                    fill="#ffffff"></path>
                </g>
                <g id="SVGRepo_iconCarrier">
                  <path
                    d="M8.96173 18.9109L9.42605 18.3219L8.96173 18.9109ZM12 5.50063L11.4596 6.02073C11.601 6.16763 11.7961 6.25063 12 6.25063C12.2039 6.25063 12.399 6.16763 12.5404 6.02073L12 5.50063ZM15.0383 18.9109L15.5026 19.4999L15.0383 18.9109ZM9.42605 18.3219C7.91039 17.1271 6.25307 15.9603 4.93829 14.4798C3.64922 13.0282 2.75 11.3345 2.75 9.1371H1.25C1.25 11.8026 2.3605 13.8361 3.81672 15.4758C5.24723 17.0866 7.07077 18.3752 8.49742 19.4999L9.42605 18.3219ZM2.75 9.1371C2.75 6.98623 3.96537 5.18252 5.62436 4.42419C7.23607 3.68748 9.40166 3.88258 11.4596 6.02073L12.5404 4.98053C10.0985 2.44352 7.26409 2.02539 5.00076 3.05996C2.78471 4.07292 1.25 6.42503 1.25 9.1371H2.75ZM8.49742 19.4999C9.00965 19.9037 9.55954 20.3343 10.1168 20.6599C10.6739 20.9854 11.3096 21.25 12 21.25V19.75C11.6904 19.75 11.3261 19.6293 10.8736 19.3648C10.4213 19.1005 9.95208 18.7366 9.42605 18.3219L8.49742 19.4999ZM15.5026 19.4999C16.9292 18.3752 18.7528 17.0866 20.1833 15.4758C21.6395 13.8361 22.75 11.8026 22.75 9.1371H21.25C21.25 11.3345 20.3508 13.0282 19.0617 14.4798C17.7469 15.9603 16.0896 17.1271 14.574 18.3219L15.5026 19.4999ZM22.75 9.1371C22.75 6.42503 21.2153 4.07292 18.9992 3.05996C16.7359 2.02539 13.9015 2.44352 11.4596 4.98053L12.5404 6.02073C14.5983 3.88258 16.7639 3.68748 18.3756 4.42419C20.0346 5.18252 21.25 6.98623 21.25 9.1371H22.75ZM14.574 18.3219C14.0479 18.7366 13.5787 19.1005 13.1264 19.3648C12.6739 19.6293 12.3096 19.75 12 19.75V21.25C12.6904 21.25 13.3261 20.9854 13.8832 20.6599C14.4405 20.3343 14.9903 19.9037 15.5026 19.4999L14.574 18.3219Z"
                    fill="#ffffff"></path>
                </g>
              </svg>
              <span>Favoritos</span>
            </a>
          </li>
          <li>
            <a href="carros.php">
              <svg width="24px" height="24px" viewBox="0 0 24.00 24.00" xmlns="http://www.w3.org/2000/svg"
                fill="#ffffff" stroke="#ffffff" stroke-width="0.00024000000000000003">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC"
                  stroke-width="0.192"></g>
                <g id="SVGRepo_iconCarrier">
                  <path
                    d="M16,6l3,4h2c1.11,0,2,0.89,2,2v3h-2c0,1.66-1.34,3-3,3s-3-1.34-3-3H9c0,1.66-1.34,3-3,3s-3-1.34-3-3H1v-3c0-1.11,0.89-2,2-2 l3-4H16 M10.5,7.5H6.75L4.86,10h5.64V7.5 M12,7.5V10h5.14l-1.89-2.5H12 M6,13.5c-0.83,0-1.5,0.67-1.5,1.5s0.67,1.5,1.5,1.5 s1.5-0.67,1.5-1.5S6.83,13.5,6,13.5 M18,13.5c-0.83,0-1.5,0.67-1.5,1.5s0.67,1.5,1.5,1.5s1.5-0.67,1.5-1.5S18.83,13.5,18,13.5z">
                  </path>
                  <rect fill="none" width="24" height="24"></rect>
                </g>
              </svg>
              <span>Buscar carros</span>
            </a>
          </li>
          <li>
            <a href="motos.php">
              <svg fill="#ffffff" width="24px" height="24px" viewBox="0 0 50 50" xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                  <path
                    d="M31 8C31 8 27.636719 7.925781 25.28125 10.28125C24.882813 10.679688 24.882813 11.320313 25.28125 11.71875C25.679688 12.117188 26.320313 12.117188 26.71875 11.71875C28.03125 10.40625 29.636719 10.164063 30.375 10.09375C30.578125 10.523438 30.804688 11 30.90625 11.5C30.917969 11.574219 30.941406 11.648438 30.96875 11.71875C30.894531 12.175781 30.664063 12.851563 30.1875 13.40625C29.789063 13.804688 29.398438 14 29 14C22.898438 14 21.695313 16.90625 21.09375 18.40625C20.992188 18.605469 20.90625 18.800781 20.90625 19C17.707031 19 15.304688 18.101563 14.90625 17.5C13.507813 15.101563 12.398438 15 8 15C1.101563 15 0.101563 18.414063 0 18.8125C-0.101563 19.113281 -0.0117188 19.386719 0.1875 19.6875C0.289063 19.789063 1.507813 21 3.90625 21L4.40625 21C5.804688 20.398438 7.304688 20 8.90625 20C15.007813 20 19.90625 24.898438 19.90625 31C19.90625 31.800781 19.792969 32.605469 19.59375 33.40625C21.394531 33.90625 23.414063 34 24.3125 34L24.5 34C26.300781 34 28.898438 33.507813 30 32.40625C30.5 31.90625 30.59375 31.40625 30.59375 30.90625C29.722656 24.886719 32.734375 22.15625 34.125 21.21875C34.523438 22.128906 34.929688 23.042969 35.375 23.9375C33.296875 25.539063 32 28.121094 32 30.90625C32 35.90625 36 39.90625 41 39.90625C46 39.90625 50 35.90625 50 30.90625C50 25.90625 46 22 41 22C39.601563 22 38.292969 22.304688 37.09375 22.90625C37.695313 24.105469 38.394531 25.304688 39.09375 26.40625C39.695313 26.207031 40.300781 26 41 26C43.800781 26 46 28.199219 46 31C46 33.800781 43.800781 36 41 36C38.199219 36 36 33.800781 36 31C36 29.601563 36.507813 28.398438 37.40625 27.5C36.71875 26.417969 36.03125 25.242188 35.4375 23.96875C35.929688 23.578125 36.507813 23.199219 37.09375 22.90625C36.195313 21.105469 35.289063 19.210938 34.6875 17.3125C34.652344 17.222656 34.617188 17.136719 34.5625 17.0625C33.757813 14.425781 32.980469 11.167969 32.90625 11.09375C32.894531 11.039063 32.863281 10.988281 32.84375 10.9375C32.5625 9.714844 31.875 8.53125 31.875 8.53125C31.703125 8.207031 31.367188 8.003906 31 8 Z M 37.40625 27.5C38.605469 29.5 40.011719 31.289063 41.3125 32.6875C41.511719 32.886719 41.800781 33 42 33C42.199219 33 42.488281 32.886719 42.6875 32.6875C43.085938 32.289063 43.085938 31.710938 42.6875 31.3125C41.488281 30.011719 40.199219 28.304688 39 26.40625C38.398438 26.707031 37.90625 27 37.40625 27.5 Z M 37.59375 12C36.792969 12 36.011719 12.113281 35.3125 12.3125C35.914063 14.511719 36.6875 17.386719 37.1875 18.6875C37.1875 18.789063 37.3125 18.898438 37.3125 19L37.59375 19C38.894531 19 39.710938 18.6875 40.3125 18.1875C41.011719 17.488281 41 16.488281 41 15.6875L41 15.3125C41 14.511719 41.011719 13.511719 40.3125 12.8125C39.710938 12.3125 38.894531 12 37.59375 12 Z M 9 22C4 22 0 26 0 31C0 36 4 40 9 40C13.601563 40 17.40625 36.5 17.90625 32L13.90625 32C13.40625 34.300781 11.398438 36 9 36C6.199219 36 4 33.800781 4 31C4 28.199219 6.199219 26 9 26C11.398438 26 13.40625 27.699219 13.90625 30L17.90625 30C17.40625 25.5 13.601563 22 9 22 Z M 13.90625 30L11.84375 30C11.445313 28.816406 10.347656 28 9 28C7.300781 28 6 29.300781 6 31C6 32.699219 7.300781 34 9 34C10.347656 34 11.445313 33.183594 11.84375 32L13.90625 32C14.007813 31.699219 14 31.300781 14 31C14 30.699219 14.007813 30.300781 13.90625 30Z">
                  </path>
                </g>
              </svg>
              <span>Buscar motos</span>
            </a>
          </li>
          <li>
            <a href="logout.php">
              <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                  <path opacity="0.6"
                    d="M15 2H14C11.1716 2 9.75736 2 8.87868 2.87868C8 3.75736 8 5.17157 8 8V16C8 18.8284 8 20.2426 8.87868 21.1213C9.75736 22 11.1716 22 14 22H15C17.8284 22 19.2426 22 20.1213 21.1213C21 20.2426 21 18.8284 21 16V8C21 5.17157 21 3.75736 20.1213 2.87868C19.2426 2 17.8284 2 15 2Z"
                    fill="#ffffff"></path>
                  <path opacity="0.4"
                    d="M8 8C8 6.46249 8 5.34287 8.14114 4.5H8C5.64298 4.5 4.46447 4.5 3.73223 5.23223C3 5.96447 3 7.14298 3 9.5V14.5C3 16.857 3 18.0355 3.73223 18.7678C4.46447 19.5 5.64298 19.5 8 19.5H8.14114C8 18.6571 8 17.5375 8 16V12.75V11.25V8Z"
                    fill="#ffffff"></path>
                  <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M4.46967 11.4697C4.17678 11.7626 4.17678 12.2374 4.46967 12.5303L6.46967 14.5303C6.76256 14.8232 7.23744 14.8232 7.53033 14.5303C7.82322 14.2374 7.82322 13.7626 7.53033 13.4697L6.81066 12.75L14 12.75C14.4142 12.75 14.75 12.4142 14.75 12C14.75 11.5858 14.4142 11.25 14 11.25L6.81066 11.25L7.53033 10.5303C7.82322 10.2374 7.82322 9.76256 7.53033 9.46967C7.23744 9.17678 6.76256 9.17678 6.46967 9.46967L4.46967 11.4697Z"
                    fill="#ffffff"></path>
                </g>
              </svg>
              <span>Sair</span>
            </a>
          </li>
        </div>
      </div>
    </ul>
  </nav>
  <main>
    <div class="css-1yeohtf">
      <div class="css-hsx7n0">
        <p class="chakra-text css-ppgax8">Minha conta</p>
      </div>
      <div class="css-hboir5">
        <table role="table" class="chakra-table css-1pqncud">
          <thead class="css-0">
            <tr role="row" class="css-33f4ea">
              <th class="css-hxda0">Nome</th>
              <th class="css-dimfyo">Função</th>
              <th class="css-dimfyo">CPF</th>
              <th class="css-dimfyo">Telefone</th>
              <th class="css-dimfyo">Senha</th>
              <th class="css-dimfyo">Criado em:</th>
              <th class="css-pojcl4"></th>
            </tr>
          </thead>
          <tbody class="css-0">
            <tr role="row" class="users">
              <td role="gridcell" class="css-mhkydv">
                <div class="css-111ztob">
                  <span class="chakra-avatar css-1ky3ohl"><img
                      src="https://blogdocpf.wordpress.com/wp-content/uploads/2010/04/god_of_war_psp_01.jpg"
                      class="chakra-avatar__img css-1hlhdym" /></span>
                  <div class="css-j7qwjs">
                  <input class="chakra-text css-15d5oza" type="text" value="<?php echo htmlspecialchars($usuario['NomeUsuario']); ?>" />
                    <p class="chakra-text css-1swmtg3">
                    <input class="chakra-text css-1swmtg3" type="text" value="<?php echo htmlspecialchars($usuario['Email']); ?>" />
                    </p>
                  </div>
                </div>
              </td>
              <td role="gridcell" class="css-1morw0o">
                <div class="css-j7qwjs">
                  <p class="chakra-text css-un3lm2">
                    <?php echo ($usuario['Role'] === 'user') ? 'Usuário' : 'Adminstrador'; ?></p>
                  <p class="chakra-text css-1swmtg3">ID: <?php echo htmlspecialchars($usuario['id']); ?></p>
                </div>
              </td>
              <td role="gridcell" class="css-1cg6t38">
                <p class="chakra-text css-un3lm2">
                  <?php $cpfFormatado =
                    substr($usuario['CPF'], 0, 3) . '.'
                    . substr($usuario['CPF'], 3, 3) . '.'
                    . substr($usuario['CPF'], 6, 3) . '-'
                    . substr($usuario['CPF'], 9, 2);
                  echo htmlspecialchars($cpfFormatado); ?>
                </p>
              </td>
              <td role="gridcell" class="css-1morw0o">
              <input class="chakra-text css-15d5oza" type="text" value="<?php echo htmlspecialchars($usuario['Telefone']); ?>" />
              </td>
              <td role="gridcell" class="css-1morw0o">
              <input class="chakra-text css-15d5oza" type="text" value="<?php echo htmlspecialchars($usuario['Senha']); ?>" />
              </td>
              <td role="gridcell" class="css-1cg6t38">
                <p class="chakra-text css-un3lm2"><?php $dataOriginal = $usuario['DataCadastro'];
                $dataFormatada = DateTime::createFromFormat('Y-m-d H:i:s', $dataOriginal)->format('d/m/Y' . 'ﾠ' . 'H:i:s');
                echo htmlspecialchars($dataFormatada); ?></p>
              </td>
              <td role="gridcell" class="css-1cg6t38">
                <button type="button" class="chakra-button css-1r1o2gx">
                  <p class="chakra-text css-tkmzcb">Edit</p>
                </button>
              </td>
            </tr>

            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>

</html>