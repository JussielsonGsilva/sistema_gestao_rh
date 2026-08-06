<?php

/**
 * Cria o primeiro usuário do sistema pela linha de comando.
 *
 * Existe porque o DATABASE.sql versionado contém apenas estrutura: um
 * INSERT com usuário e senha embutidos no repositório seria uma
 * credencial padrão publicada, e credencial padrão nunca é trocada.
 *
 * A senha é digitada de forma oculta e nunca passa por argumento de
 * linha de comando — argumentos ficam gravados no histórico do shell
 * e aparecem para qualquer usuário da máquina em `ps aux`.
 *
 * Uso:
 *   php scripts/criar_usuario.php
 */

// Impede execução pelo navegador: o script cria usuários sem exigir login.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Este script só pode ser executado pela linha de comando.\n");
}

require_once __DIR__ . "/../app/config/conexao.php";

/**
 * Lê uma linha digitada pelo usuário no terminal.
 *
 * @param  string $rotulo Texto exibido antes da entrada
 * @return string         Conteúdo digitado, sem espaços nas pontas
 */
function lerEntrada(string $rotulo): string
{
    echo $rotulo;
    return trim((string) fgets(STDIN));
}

/**
 * Lê uma senha do terminal sem exibir os caracteres digitados.
 *
 * Desliga o eco do terminal com `stty -echo` durante a digitação e o
 * religa em seguida, para que a senha não fique visível na tela nem
 * possa ser lida por quem estiver olhando.
 *
 * @param  string $rotulo Texto exibido antes da entrada
 * @return string         Senha digitada
 */
function lerSenhaOculta(string $rotulo): string
{
    echo $rotulo;

    // shell_exec pode estar desabilitado por configuração do PHP; nesse
    // caso a senha aparece na tela, mas o script continua funcionando.
    $ecoDesligado = false;

    if (function_exists('shell_exec')) {
        shell_exec('stty -echo 2>/dev/null');
        $ecoDesligado = true;
    }

    $senha = trim((string) fgets(STDIN));

    if ($ecoDesligado) {
        shell_exec('stty echo 2>/dev/null');
    }

    // A quebra de linha do Enter não apareceu porque o eco estava desligado
    echo PHP_EOL;

    return $senha;
}

echo "=== Cadastro de usuário do Sistema de Gestão de RH ===" . PHP_EOL . PHP_EOL;

$nome  = lerEntrada('Nome completo: ');
$email = lerEntrada('E-mail (usado para login): ');

if ($nome === '' || $email === '') {
    exit("Erro: nome e e-mail são obrigatórios." . PHP_EOL);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Erro: o e-mail informado não é válido." . PHP_EOL);
}

// Verifica duplicidade antes de pedir a senha, para não fazer o usuário
// digitar duas vezes uma senha que seria descartada
$consulta = $conexao->prepare('SELECT id FROM usuarios WHERE email = ?');
$consulta->execute([$email]);

if ($consulta->fetch()) {
    exit("Erro: já existe um usuário cadastrado com este e-mail." . PHP_EOL);
}

$senha     = lerSenhaOculta('Senha: ');
$confirmar = lerSenhaOculta('Confirme a senha: ');

if ($senha !== $confirmar) {
    exit("Erro: as senhas não coincidem." . PHP_EOL);
}

// 8 caracteres é o mínimo recomendado pelo NIST (SP 800-63B) para senhas
// escolhidas pelo usuário
if (strlen($senha) < 8) {
    exit("Erro: a senha deve ter pelo menos 8 caracteres." . PHP_EOL);
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$insercao = $conexao->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
$insercao->execute([$nome, $email, $senhaHash]);

echo PHP_EOL . "Usuário criado com sucesso (ID {$conexao->lastInsertId()})." . PHP_EOL;
echo "Acesse o sistema pela URL onde o projeto está publicado." . PHP_EOL;
