function menuShow() {
  let menuMobile = document.querySelector(".mobile-menu");
  if (menuMobile.classList.contains("open")) {
    menuMobile.classList.remove("open");
    document.querySelector(".icon").src =
      "img/utilitarios/menu_mobile_open.svg";
  } else {
    menuMobile.classList.add("open");
    document.querySelector(".icon").src =
      "img/utilitarios/menu_mobile_close.svg";
  }
}

function toggleTab(tab) {
  // Seleciona todos os elementos com a classe "menu-item"
  const menuItems = document.querySelectorAll(".menu-item");

  // Loop através dos itens e atualiza as classes
  menuItems.forEach((item) => {
    // Remove as classes "actived" e "false"
    item.classList.remove("actived", "false");

    // Adiciona a classe "actived" no item selecionado e "false" nos outros
    if (item.getAttribute("data-qa") === `Tabs_${tab}`) {
      item.classList.add("actived");
    } else if (item.classList.contains("menu-item")) {
      item.classList.add("false");
    }
  });
}

// SCRIPT DO SWIPER
const swiper = new Swiper(".swiper", {
  slidesPerView: 5,
  spaceBetween: 20,
  loop: true,
  autoplay: {
    delay: 1750,
    disableOnInteraction: false,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
});
// SCRIPT DO SWIPER

//SCRIPT DO EXIBIR/OCULTAR SENHA
document.getElementById("toggleSenha").addEventListener("click", function () {
  const senhaField = document.getElementById("Senha");
  const tipo = senhaField.type === "password" ? "text" : "password";
  senhaField.type = tipo;

  this.textContent = tipo === "password" ? "🙉" : "🙈";
});

const toggleSenhaLoginBtn = document.getElementById("toggleSenhaLogin");
const senhaLoginInput = document.getElementById("SenhaLogin");

toggleSenhaLoginBtn.addEventListener("click", function () {
  if (senhaLoginInput.type === "password") {
    senhaLoginInput.type = "text"; // Mostrar senha
    toggleSenhaLoginBtn.textContent = "🙈"; // Ícone de senha visível
  } else {
    senhaLoginInput.type = "password"; // Ocultar senha
    toggleSenhaLoginBtn.textContent = "🙉"; // Ícone de senha oculta
  }
});

//SCRIPT DO EXIBIR/OCULTAR SENHA

// Modal Cadastro
var modalCadastro = document.getElementById("meuModalCadastro");
var btnCadastro = document.getElementById("abrindoModalBtn");
var spanCadastro = document.getElementById("fecharModalCadastroBtn");

btnCadastro.onclick = function () {
  modalCadastro.style.display = "block";
};

spanCadastro.onclick = function () {
  modalCadastro.style.display = "none";
};

window.onclick = function (event) {
  if (event.target == modalCadastro) {
    modalCadastro.style.display = "none";
  }
};

function resetForm() {
  document.getElementById("formCadastro").reset();

}

// Modal Login
var modalLogin = document.getElementById("meuModalLogin");
var btnLogin = document.getElementById("abrindoModalLogin");
var spanLogin = document.getElementById("fecharModalLoginBtn");

btnLogin.onclick = function (event) {
  event.preventDefault(); // Prevenir o comportamento padrão do link
  modalLogin.style.display = "block";
  resetLoginForm();
};

spanLogin.onclick = function () {
  modalLogin.style.display = "none";
  location.reload()
};

window.onclick = function (event) {
  if (event.target == modalLogin) {
    modalLogin.style.display = "none";
    location.reload()
  }
};

function resetLoginForm() {
  document.getElementById("formLogin").reset();
  document.getElementById("resultadoLogin").innerHTML = "";
}
