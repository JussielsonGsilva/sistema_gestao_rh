<?php
require_once __DIR__ . "/../config/conexao.php";

class LoginController {

    public static function validar() {
        global $conexao;

        $email = trim($_POST['email']);
        $senhaDigitada = $_POST['senha'];

        // Buscar usuário pelo email
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificar se encontrou o usuário
        if ($usuario && password_verify($senhaDigitada, $usuario['senha'])) {

            $_SESSION['usuario'] = $usuario;

            header("Location: index.php?page=home");
            exit;

        } else {

            $_SESSION['mensagem'] = "Usuário ou senha incorretos!";
            header("Location: ?page=login");
            exit;
        }
    }

    public static function logout() {
        session_start();
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}