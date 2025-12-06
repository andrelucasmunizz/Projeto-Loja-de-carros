<?php
include_once "ClsLojaCarros.php";

session_start();  // Inicia a sessão

$Cls = new ClsLojaCarros();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['CPF']) && isset($_POST['NomeUsuario'])) {
            // Cadastro de usuário
            $CPF = filter_input(INPUT_POST, "CPF", FILTER_SANITIZE_SPECIAL_CHARS);
            $NomeUsuario = filter_input(INPUT_POST, "NomeUsuario", FILTER_SANITIZE_SPECIAL_CHARS);
            $Estado = filter_input(INPUT_POST, "Estado", FILTER_SANITIZE_SPECIAL_CHARS);
            $Telefone = filter_input(INPUT_POST, "Telefone", FILTER_SANITIZE_SPECIAL_CHARS);
            $Email = filter_input(INPUT_POST, "Email", FILTER_SANITIZE_EMAIL);
            $Senha = filter_input(INPUT_POST, "Senha", FILTER_SANITIZE_SPECIAL_CHARS);
            $Role = 'user'; // Por padrão, todos os usuários serão cadastrados como 'user'

            // Definindo os valores usando os setters da classe
            $Cls->setCPF($CPF);
            $Cls->setNomeUsuario($NomeUsuario);
            $Cls->setEstado($Estado);
            $Cls->setTelefone($Telefone);
            $Cls->setEmail($Email);
            $Cls->setSenha($Senha);
            $Cls->setRole($Role); // Definindo o role para 'user'

            // Realizando o cadastro do usuário
            echo $Cls->cadastrarUsuario();
        } 
        else if (isset($_POST['EmailLogin']) && isset($_POST['SenhaLogin'])) {
            // Login de usuário
            $EmailLogin = filter_input(INPUT_POST, "EmailLogin", FILTER_SANITIZE_EMAIL);
            $SenhaLogin = filter_input(INPUT_POST, "SenhaLogin", FILTER_SANITIZE_SPECIAL_CHARS);

            // Definindo os valores de login usando os setters da classe
            $Cls->setEmail($EmailLogin);
            $Cls->setSenha($SenhaLogin);

            // Realizando o login do usuário
            $loginMessage = $Cls->loginUsuario();

            // Se o login for bem-sucedido, armazene os dados na sessão
            if (strpos($loginMessage, "Login realizado com sucesso") !== false) {
                echo "<br>Bem-vindo, " . $_SESSION['usuario']['NomeUsuario'] . "!";
            } else {
                echo $loginMessage;
            }
        } else {
            echo "Parâmetros inválidos.";
        }
    } catch (Exception $e) {
        echo "Erro: " . $e->getMessage();
    }
}
?>
