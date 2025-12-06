<?php
session_start();
include_once "conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $CPF = filter_input(INPUT_POST, "CPF", FILTER_SANITIZE_SPECIAL_CHARS);
    $NomeUsuario = filter_input(INPUT_POST, "NomeUsuario", FILTER_SANITIZE_SPECIAL_CHARS);
    $Estado = filter_input(INPUT_POST, "Estado", FILTER_SANITIZE_SPECIAL_CHARS);
    $Telefone = filter_input(INPUT_POST, "Telefone", FILTER_SANITIZE_SPECIAL_CHARS);
    $Email = filter_input(INPUT_POST, "Email", FILTER_SANITIZE_EMAIL);
    $Senha = filter_input(INPUT_POST, "Senha", FILTER_SANITIZE_SPECIAL_CHARS);

    try {
        // Atualiza o perfil no banco de dados
        $Comando = $conexao->prepare("
            UPDATE Usuarios 
            SET CPF = ?, NomeUsuario = ?, Estado = ?, Telefone = ?, Email = ?, Senha = ?
            WHERE id = ?
        ");

        $Comando->bindParam(1, $CPF);
        $Comando->bindParam(2, $NomeUsuario);
        $Comando->bindParam(3, $Estado);
        $Comando->bindParam(4, $Telefone);
        $Comando->bindParam(5, $Email);
        $Comando->bindParam(6, $Senha); // Opcional: adicione hash para segurança
        $Comando->bindParam(7, $_SESSION['usuario']['id']);

        if ($Comando->execute()) {
            // Atualiza os dados na sessão
            $_SESSION['usuario'] = array_merge($_SESSION['usuario'], [
                'CPF' => $CPF,
                'NomeUsuario' => $NomeUsuario,
                'Estado' => $Estado,
                'Telefone' => $Telefone,
                'Email' => $Email,
                'Senha' => $Senha
            ]);

            header("Location: profile.php?status=sucesso");
            echo "<br>Bem-vindo, " . $_SESSION['usuario']['NomeUsuario'] . "!";
            exit();
        } else {
            header("Location: profile.php?status=erro");
            exit();
        }
    } catch (PDOException $Erro) {
        header("Location: profile.php?status=erro&mensagem=" . urlencode($Erro->getMessage()));
        exit();
    }
} else {
    header("Location: profile.php");
    exit();
}
