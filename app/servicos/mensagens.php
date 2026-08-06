<?php

/**
 * Mensagens de retorno exibidas após uma ação (padrão "flash").
 *
 * Existiam apenas como texto solto em $_SESSION['mensagem'], sempre
 * renderizado em verde. "Usuário ou senha incorretos!" aparecia com a
 * mesma cor de "Cadastrado com sucesso!", o que inverte o sinal que a
 * cor deveria dar.
 */

/**
 * Guarda uma mensagem para ser exibida na próxima tela.
 *
 * @param  string $texto Mensagem para o usuário
 * @param  string $tipo  'sucesso' ou 'erro'
 * @return void
 */
function definirMensagem(string $texto, string $tipo = 'sucesso'): void
{
    $_SESSION['mensagem']      = $texto;
    $_SESSION['mensagem_tipo'] = $tipo === 'erro' ? 'erro' : 'sucesso';
}

/**
 * Renderiza a mensagem pendente e a remove da sessão.
 *
 * Só pode ser exibida uma vez: se ficasse na sessão, reapareceria em
 * toda tela seguinte, sem relação com a ação que a gerou.
 *
 * @return void
 */
function exibirMensagem(): void
{
    if (empty($_SESSION['mensagem'])) {
        return;
    }

    $texto = $_SESSION['mensagem'];
    $tipo  = $_SESSION['mensagem_tipo'] ?? 'sucesso';

    // Verde para confirmação, vermelho para falha
    $estilo = $tipo === 'erro'
        ? 'background:#ffdddd; color:#a30000; border:1px solid #f5c2c2;'
        : 'background:#d4edda; color:#155724; border:1px solid #c3e6cb;';

    // htmlspecialchars porque parte das mensagens carrega texto digitado
    // pelo usuário, que sem escape vira HTML na página
    printf(
        '<div style="%s padding:10px 15px; border-radius:5px; margin-bottom:15px; font-weight:bold;">%s</div>',
        $estilo,
        htmlspecialchars($texto)
    );

    unset($_SESSION['mensagem'], $_SESSION['mensagem_tipo']);
}
