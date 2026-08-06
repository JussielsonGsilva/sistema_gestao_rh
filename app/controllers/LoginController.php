<?php
require_once __DIR__ . "/../config/conexao.php";

class LoginController {

    /**
     * Autentica o usuário a partir do e-mail e da senha enviados.
     *
     * Em caso de sucesso, guarda na sessão apenas o necessário para
     * identificar o usuário e redireciona para a home. Em caso de falha,
     * volta para o login com mensagem genérica.
     *
     * @return void
     */
    public static function validar() {
        global $conexao;

        $email         = trim($_POST['email'] ?? '');
        $senhaDigitada = $_POST['senha'] ?? '';

        $sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":email", $email);
        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senhaDigitada, $usuario['senha'])) {

            // Novo ID de sessão a cada login: se alguém conseguiu fixar um
            // ID conhecido no navegador da vítima antes da autenticação,
            // ele deixa de valer no momento em que passaria a ter uso.
            session_regenerate_id(true);

            // Guarda só o que as telas usam. Antes o registro inteiro ia
            // para a sessão, incluindo o hash da senha, que ficava gravado
            // no arquivo de sessão do servidor sem necessidade nenhuma.
            $_SESSION['usuario'] = [
                'id'    => $usuario['id'],
                'nome'  => $usuario['nome'],
                'email' => $usuario['email'],
            ];

            header("Location: ?page=home");
            exit;
        }

        // Mensagem única para e-mail inexistente e senha errada: informar
        // qual dos dois falhou entrega a lista de e-mails cadastrados.
        definirMensagem("Usuário ou senha incorretos!", "erro");
        header("Location: ?page=login");
        exit;
    }

    /**
     * Encerra a sessão do usuário.
     *
     * @return void
     */
    public static function logout() {
        // session_start() foi removido daqui: o index.php já inicia a
        // sessão antes de chamar o controller, e iniciar de novo gera
        // aviso do PHP ("session already active").

        // Limpar $_SESSION é necessário porque session_destroy() sozinho
        // não apaga os dados da requisição atual.
        $_SESSION = [];

        // O cookie também precisa ser removido: sem isso o navegador
        // continua enviando o identificador da sessão destruída.
        if (ini_get('session.use_cookies')) {
            $parametros = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametros['path'],
                $parametros['domain'],
                $parametros['secure'],
                $parametros['httponly']
            );
        }

        session_destroy();

        header("Location: ?page=login");
        exit;
    }
}
