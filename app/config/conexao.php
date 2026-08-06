<?php

/**
 * Conexão com o banco de dados MySQL via PDO.
 *
 * Disponibiliza a variável $conexao para os controllers.
 * As credenciais vêm do arquivo .env — nunca do código-fonte.
 */

require_once __DIR__ . '/ambiente.php';

// O .env fica na raiz do projeto, dois níveis acima de app/config/
carregarAmbiente(dirname(__DIR__, 2) . '/.env');

$bancoHost    = ambiente('DB_HOST', '127.0.0.1');
$bancoPorta   = ambiente('DB_PORT', '3306');
$bancoNome    = ambiente('DB_NAME', 'sistema_gestao_rh');
$bancoUsuario = ambiente('DB_USER');
$bancoSenha   = ambiente('DB_PASS');

$dsn = "mysql:host={$bancoHost};port={$bancoPorta};dbname={$bancoNome};charset=utf8mb4";

try {
    $conexao = new PDO($dsn, $bancoUsuario, $bancoSenha, [
        // Exceções em vez de códigos de erro silenciosos: um INSERT que
        // falha sem avisar é pior do que um erro visível no log.
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

        // Devolve apenas array associativo. O padrão traz cada coluna
        // duplicada (índice numérico + nome), dobrando o uso de memória.
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

        // Prepared statements de verdade, no servidor MySQL, em vez da
        // emulação do PDO. A emulação monta a query como texto e depende
        // do escape do driver; o modo nativo separa comando e dados.
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $erro) {
    // A mensagem original expõe host, banco e usuário. Ela vai para o
    // log; o usuário final vê apenas um aviso genérico.
    registrarLog('Falha na conexão com o banco: ' . $erro->getMessage());

    if (ambiente('APP_AMBIENTE', 'producao') === 'desenvolvimento') {
        die('Erro ao conectar ao banco de dados: ' . $erro->getMessage());
    }

    http_response_code(500);
    die('Não foi possível conectar ao banco de dados. Tente novamente mais tarde.');
}
