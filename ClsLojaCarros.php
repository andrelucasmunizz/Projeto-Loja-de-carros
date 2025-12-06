<?php
class ClsLojaCarros {
    private $CPF;
    private $NomeUsuario;
    private $Estado;
    private $Telefone;
    private $Email;
    private $Senha;
    private $Role;

    // Métodos getters
    public function getCPF() {
        return $this->CPF;
    }

    public function getNomeUsuario() {
        return $this->NomeUsuario;
    }

    public function getEstado() {
        return $this->Estado;
    }

    public function getTelefone() {
        return $this->Telefone;
    }

    public function getEmail() {
        return $this->Email;
    }

    public function getSenha() {
        return $this->Senha;
    }

    public function getRole() {
        return $this->Role;
    }

    // Métodos setters
    public function setCPF($CPF) {
        if (strlen($CPF) == 11 && ctype_digit($CPF)) {
            $this->CPF = $CPF;
        } else {
            throw new Exception("CPF inválido.");
        }
    }

    public function setNomeUsuario($NomeUsuario) {
        if (!empty($NomeUsuario)) {
            $this->NomeUsuario = $NomeUsuario;
        } else {
            throw new Exception("Nome de usuário não pode ser vazio.");
        }
    }

    public function setEstado($Estado) {
        if (strlen($Estado) == 2) {
            $this->Estado = $Estado;
        } else {
            throw new Exception("Estado inválido.");
        }
    }

    public function setTelefone($Telefone) {
        if (strlen($Telefone) == 11 && ctype_digit($Telefone)) {
            $this->Telefone = $Telefone;
        } else {
            throw new Exception("Telefone inválido.");
        }
    }

    public function setEmail($Email) {
        if (filter_var($Email, FILTER_VALIDATE_EMAIL)) {
            $this->Email = $Email;
        } else {
            throw new Exception("E-mail inválido.");
        }
    }

    public function setSenha($Senha) {
        if (!empty($Senha)) {
            $this->Senha = $Senha;
        } else {
            throw new Exception("Senha não pode ser vazia.");
        }
    }

    public function setRole($Role) {
        if ($Role == 'user' || $Role == 'admin') {
            $this->Role = $Role;
        } else {
            throw new Exception("Role inválido.");
        }
    }

    // Método para cadastrar o usuário no banco de dados
    public function cadastrarUsuario() {
        include_once "conexao.php";

        try {
            $Comando = $conexao->prepare("INSERT INTO Usuarios (CPF, NomeUsuario, Estado, Telefone, Email, Senha, Role) 
                                          VALUES (?, ?, ?, ?, ?, ?, ?)");
            $Comando->bindParam(1, $this->CPF);
            $Comando->bindParam(2, $this->NomeUsuario);
            $Comando->bindParam(3, $this->Estado);
            $Comando->bindParam(4, $this->Telefone);
            $Comando->bindParam(5, $this->Email);
            $Comando->bindParam(6, $this->Senha);
            $Comando->bindParam(7, $this->Role);

            if ($Comando->execute()) {
                return "Usuário cadastrado com sucesso.";
            } else {
                return "Erro ao cadastrar usuário.";
            }
        } catch (PDOException $Erro) {
            return "Erro: " . $Erro->getMessage();
        }
    }

    // Método para login do usuário
    public function loginUsuario() {
        include_once "conexao.php";

        try {
            $Comando = $conexao->prepare("SELECT * FROM Usuarios WHERE Email = ? AND Senha = ?");
            $Comando->bindParam(1, $this->Email);
            $Comando->bindParam(2, $this->Senha);

            $Comando->execute();

            if ($Comando->rowCount() > 0) {
                // Recupera os dados do usuário do banco
                $usuario = $Comando->fetch(PDO::FETCH_ASSOC);

                // Preenche as propriedades da classe com os dados do usuário
                $this->CPF = $usuario['CPF'];
                $this->NomeUsuario = $usuario['NomeUsuario'];
                $this->Estado = $usuario['Estado'];
                $this->Telefone = $usuario['Telefone'];
                $this->Email = $usuario['Email'];
                $this->Senha = $usuario['Senha'];
                $this->Role = $usuario['Role'];

                // Armazena as informações do usuário na sessão
                $_SESSION['usuario'] = $usuario;

                return "Login realizado com sucesso.";
            } else {
                return "<br>E-mail ou senha incorretos.";
            }
        } catch (PDOException $Erro) {
            return "Erro: " . $Erro->getMessage();
        }
    }
}
?>
