<?php
require_once __DIR__ . "/../config/conexao.php";

class UsuariosController {

    public static function salvar() {
        global $conexao;       

        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senha = $_POST['senha'];
        $confirmar = $_POST['confirmar_senha'];

        // 1. Verificar se as senhas batem
        if ($senha !== $confirmar) {
            $_SESSION['mensagem'] = "As senhas não coincidem!";
            header("Location: ?page=usuarios_cadastrar");
            exit;
        }

        // 2. Validar força da senha
        $regex = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/";

        if (!preg_match($regex, $senha)) {
            $_SESSION['mensagem'] = "A senha não atende aos requisitos mínimos!";
            header("Location: ?page=usuarios_cadastrar");
            exit;
        }

        // 3. Verificar se o email já existe
        $sql = "SELECT id FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":email", $email);
        $stmt->execute();

        if ($stmt->fetch()) {
            $_SESSION['mensagem'] = "Já existe um usuário cadastrado com este e-mail!";
            header("Location: ?page=usuarios_cadastrar");
            exit;
        }

        // 4. Criptografar senha
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        // 5. Inserir no banco com tratamento de erro
        try {
            $sql = "INSERT INTO usuarios (nome, email, senha) 
                    VALUES (:nome, :email, :senha)";

            $stmt = $conexao->prepare($sql);
            $stmt->bindParam(":nome", $nome);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":senha", $senhaHash);

            if ($stmt->execute()) {
                $_SESSION['mensagem'] = "Usuário cadastrado com sucesso!";
            } else {
                $_SESSION['mensagem'] = "Erro ao cadastrar usuário!";
            }

        } catch (PDOException $e) {
            $_SESSION['mensagem'] = "Erro ao cadastrar usuário: " . $e->getMessage();
        }

        header("Location: ?page=login");
        exit;
    }
}
