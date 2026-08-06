<?php

/**
 * Proteção contra CSRF (Cross-Site Request Forgery).
 *
 * O ataque funciona assim: o navegador da vítima envia o cookie de
 * sessão automaticamente em qualquer requisição para o sistema, inclusive
 * nas disparadas por outro site. Uma página maliciosa com
 * <img src="http://sistema/?page=colaboradores_excluir&id=1"> apagaria o
 * registro sem que a vítima clicasse em nada — bastava estar logada.
 *
 * A defesa é um valor secreto que só existe dentro da sessão e precisa
 * voltar em cada operação que altera dados. O site atacante não tem como
 * ler esse valor, porque a política de mesma origem do navegador impede
 * que ele leia o HTML das páginas do sistema.
 */

/**
 * Devolve o token da sessão, criando-o na primeira chamada.
 *
 * @return string Token em hexadecimal
 */
function obterTokenCsrf(): string
{
    if (empty($_SESSION['csrf_token'])) {
        // random_bytes usa o gerador criptográfico do sistema. rand() e
        // uniqid() são previsíveis e não servem para valor secreto.
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Monta o campo oculto com o token, para colar dentro do <form>.
 *
 * @return string HTML do input hidden
 */
function campoTokenCsrf(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(obterTokenCsrf()) . '">';
}

/**
 * Verifica se o token recebido confere com o da sessão.
 *
 * @param  mixed $tokenRecebido Valor vindo de $_POST['csrf_token']
 * @return bool                 true quando o token é válido
 */
function tokenCsrfValido(mixed $tokenRecebido): bool
{
    if (empty($_SESSION['csrf_token']) || !is_string($tokenRecebido)) {
        return false;
    }

    // hash_equals compara em tempo constante. Uma comparação com ===
    // vazaria, pelo tempo de resposta, quantos caracteres iniciais estão
    // certos, permitindo descobrir o token byte a byte.
    return hash_equals($_SESSION['csrf_token'], $tokenRecebido);
}

/**
 * Interrompe a requisição quando o token é inválido.
 *
 * Usada no início do processamento de qualquer operação que grave,
 * altere ou apague dados.
 *
 * @param  string $caminhoRedirecionamento Para onde mandar o usuário
 * @return void
 */
function exigirTokenCsrf(string $caminhoRedirecionamento): void
{
    if (tokenCsrfValido($_POST['csrf_token'] ?? null)) {
        return;
    }

    registrarLog(
        'Requisição recusada por token CSRF inválido. Origem: '
        . ($_SERVER['REMOTE_ADDR'] ?? 'desconhecida')
        . ' | Destino: ' . ($_SERVER['REQUEST_URI'] ?? '')
    );

    $mensagem = 'Sessão expirada ou requisição inválida. Tente novamente.';

    definirMensagem($mensagem, "erro");
    header("Location: {$caminhoRedirecionamento}");
    exit;
}
