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
            definirMensagem("As senhas não coincidem!", "erro");
            header("Location: ?page=usuarios_cadastrar");
            exit;
        }

        // 2. Validar força da senha
        $regex = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/";

        if (!preg_match($regex, $senha)) {
            definirMensagem("A senha não atende aos requisitos mínimos!", "erro");
            header("Location: ?page=usuarios_cadastrar");
            exit;
        }

        // 3. Verificar se o email já existe
        $sql = "SELECT id FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":email", $email);
        $stmt->execute();

        if ($stmt->fetch()) {
            definirMensagem("Já existe um usuário cadastrado com este e-mail!", "erro");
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
                definirMensagem("Usuário cadastrado com sucesso!", "sucesso");
            } else {
                definirMensagem("Erro ao cadastrar usuário!", "erro");
            }

        } catch (PDOException $e) {
            // A mensagem original do PDO carrega nome de tabela, de coluna
            // e trecho da query. Ela vai para o log; o usuário vê um aviso
            // genérico, que não ajuda quem está sondando o sistema.
            registrarLog('Falha ao cadastrar usuário: ' . $e->getMessage());

            definirMensagem("Não foi possível cadastrar o usuário. Tente novamente.", "erro");
        }

        // Volta para a home: quem cadastra agora já está autenticado,
        // então mandar para a tela de login não faz mais sentido.
        header("Location: ?page=home");
        exit;
    }
}
