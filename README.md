# Speedway – Plataforma de Compra e Venda de Veículos

![PHP](https://img.shields.io/badge/PHP-8.0%2B-blue.svg)
![License](https://img.shields.io/badge/license-MIT-blue.svg)
<!-- Optionally connect build status if CI available -->

## 🚗 O que é o Speedway?

**Speedway** é uma plataforma web para compra, venda e gerenciamento de anúncios de carros e motos. Feito em PHP com MySQL, Bootstrap e CSS customizado, oferece uma experiência amigável para usuários finais e administradores gerenciarem veículos, perfis e favoritos.

---

## ⭐️ Principais Funcionalidades e Benefícios

- **Cadastro e Login de Usuários**: Sistema seguro com autenticação por sessão.
- **Gerenciamento de Anúncios**: Usuários podem anunciar carros e motos, editar anúncios e controlar seus veículos.
- **Dashboard para Administração**: Acesso restrito para administradores gerenciarem usuários e veículos cadastrados.
- **Pesquisa e Filtros**: Interface intuitiva para busca de carros e motos por marcas ou categorias.
- **Favoritos**: Salve veículos de interesse para revisão rápida.
- **Design Responsivo**: Visual agradável e responsivo para dispositivos móveis e desktop.

---

## 🚀 Como começar

### 1. **Pré-requisitos**

- PHP >= 8.0
- MySQL ou MariaDB
- Servidor HTTP (Apache, Nginx, XAMPP, etc)
- Composer (se adicionar dependências externas)

### 2. **Clone o repositório**

```bash
git clone https://github.com/andrelucasmunizz/Projeto-Loja-de-carros.git
cd Projeto-Loja-de-carros
```

### 3. **Configuração do Banco de Dados**

- Crie o banco rodando o conteúdo do arquivo [`Database.sql`](Database.sql) no seu MySQL.
- O padrão no arquivo [`conexao.php`](conexao.php):
  ```php
  $Bco = 'etec';
  $Usuario = 'root'; 
  $Senha = '';
  ```
  Ajuste conforme seu ambiente.

### 4. **Configuração do Servidor**

Coloque o projeto na `www/` ou `htdocs/` do seu servidor local, por exemplo:
```
cp -R Projeto-Loja-de-carros/ /var/www/html/
```

- Certifique-se que a extensão PDO do PHP está habilitada (`php_pdo_mysql`).
- Permissões para escrita em diretórios necessários (caso trabalhe com uploads).

### 5. **Inicie o Servidor e Acesse**

Abra [http://localhost/Projeto-Loja-de-carros/index.php](http://localhost/Projeto-Loja-de-carros/index.php) em seu navegador.

---

## ⚡️ Exemplos de Uso

#### Cadastro de Usuário

No formulário de cadastro (`index.php` ou `indexLogado.php` – Modal "Cadastre-se aqui"):

```plaintext
Nome: Maria Silva
CPF: 12345678901
UF: SP
Telefone: 11999999999
Email: maria@email.com
Senha: ********
```

#### Login

No formulário de login (Modal "Entrar"):

```plaintext
Email: maria@email.com
Senha: ********
```

#### Cadastro de Veículo (Acesso autenticado)

- Clique em **Vender meu carro** ou **Vender minha moto** no menu lateral do dashboard após login.

---

## 🛠️ Estrutura de Pastas Principal

```
/
├── admin-pages/
│   ├── usersBD.php
│   ├── carsDB.php
│   └── profileAdmin.php
├── css/
├── js/
├── img/
├── index.php
├── indexLogado.php
├── profile.php
├── anuncios.php
├── carros.php
├── motos.php
├── carsell.php
├── bikesell.php
├── ajuda.php
├── cadastroUsuario.php
├── atualizarPerfil.php
├── ClsLojaCarros.php
├── conexao.php
├── Database.sql
└── dashboard.php
```
Consulte cada arquivo para recursos e rotas específicos.

---

## 📚 Onde obter ajuda / Documentação

- Arquivo de suporte: [`ajuda.php`](ajuda.php)
- Documentação extra (quando existir) será adicionada na pasta `/docs` ou Wiki.
- Sugestões ou problemas? Abra uma *issue* ou solicite via e-mail do mantenedor.

---

## 👥 Manutenção & Contribuição

- **Mantenedor:** [@andrelucasmunizz](https://github.com/andrelucasmunizz)
- Dúvidas, sugestões ou bugs? Abra uma *issue* ou entre em contato via GitHub.
- Para contribuir:
  - Consulte o arquivo [`CONTRIBUTING.md`](docs/CONTRIBUTING.md) para orientações detalhadas.
  - Faça um fork, crie uma branch, submeta um pull request.
- Licença em [`LICENSE`](LICENSE).

---

## 📄 Links úteis

- [CONTRIBUTING.md](docs/CONTRIBUTING.md) _(Como contribuir)_
- [LICENSE](LICENSE) _(Licença do projeto)_
- [Database.sql](Database.sql) _(Estrutura do banco de dados)_

---

> © Speedway 2025. Feito com dedicação para acelerar seus negócios de veículos!
