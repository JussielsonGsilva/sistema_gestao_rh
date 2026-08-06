<?php

/**
 * Carregador de variáveis de ambiente a partir do arquivo .env.
 *
 * O projeto é PHP puro, sem Composer, então não há vlucas/phpdotenv:
 * este leitor cobre o formato simples CHAVE=valor que o projeto usa.
 *
 * Motivo de existir: manter credenciais fora do código-fonte. O
 * repositório é público — qualquer senha escrita em arquivo .php
 * versionado vira senha publicada.
 */

/**
 * Lê o arquivo .env e registra cada par CHAVE=valor no ambiente do PHP.
 *
 * Roda apenas uma vez por requisição, mesmo que seja chamada várias
 * vezes (arquivos diferentes podem incluir a conexão).
 *
 * @param  string $caminhoArquivo Caminho absoluto do arquivo .env
 * @return void
 * @throws RuntimeException Se o arquivo não existir ou não for legível
 */
function carregarAmbiente(string $caminhoArquivo): void
{
    // Guarda de execução única: sem isso, um segundo carregamento
    // sobrescreveria valores que o servidor web já tenha definido.
    static $jaCarregado = false;

    if ($jaCarregado) {
        return;
    }

    if (!is_readable($caminhoArquivo)) {
        throw new RuntimeException(
            "Arquivo de configuração .env não encontrado em: {$caminhoArquivo}"
        );
    }

    $linhas = file($caminhoArquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($linhas as $linha) {
        $linha = trim($linha);

        // Ignora linhas de comentário e linhas sem o separador '='
        if ($linha === '' || str_starts_with($linha, '#') || !str_contains($linha, '=')) {
            continue;
        }

        // Divide apenas no primeiro '=': a senha pode conter '=' no meio
        [$chave, $valor] = explode('=', $linha, 2);

        $chave = trim($chave);
        $valor = trim($valor);

        // Remove aspas ao redor do valor, se houver
        if (strlen($valor) >= 2) {
            $primeiro = $valor[0];
            $ultimo   = $valor[strlen($valor) - 1];

            if (($primeiro === '"' && $ultimo === '"') || ($primeiro === "'" && $ultimo === "'")) {
                $valor = substr($valor, 1, -1);
            }
        }

        // putenv() em vez de $_ENV direto para que getenv() também enxergue
        putenv("{$chave}={$valor}");
        $_ENV[$chave] = $valor;
    }

    $jaCarregado = true;
}

/**
 * Devolve o valor de uma variável de ambiente.
 *
 * @param  string      $chave  Nome da variável (ex.: 'DB_PASS')
 * @param  string|null $padrao Valor devolvido quando a variável não existe
 * @return string|null         Valor da variável ou o padrão informado
 */
function ambiente(string $chave, ?string $padrao = null): ?string
{
    $valor = getenv($chave);

    // getenv() devolve false quando a variável não existe; string vazia
    // é tratada como ausência porque no .env significa "não preenchido".
    if ($valor === false || $valor === '') {
        return $padrao;
    }

    return $valor;
}

/**
 * Registra uma mensagem técnica no arquivo de log da aplicação.
 *
 * Usado para guardar o detalhe do erro sem mostrá-lo ao usuário final:
 * a mensagem de exceção pode conter host, nome do banco e usuário.
 *
 * @param  string $mensagem Texto a ser registrado
 * @return void
 */
function registrarLog(string $mensagem): void
{
    // Sobe dois níveis: este arquivo está em app/config/, e a pasta de
    // logs fica na raiz do projeto.
    $pastaLogs = dirname(__DIR__, 2) . '/logs';

    if (!is_dir($pastaLogs)) {
        // 0750: dono lê/escreve, grupo lê, ninguém mais enxerga
        mkdir($pastaLogs, 0750, true);
    }

    $linha = sprintf(
        "[%s] %s%s",
        date('Y-m-d H:i:s'),
        $mensagem,
        PHP_EOL
    );

    file_put_contents($pastaLogs . '/aplicacao.log', $linha, FILE_APPEND | LOCK_EX);
}
