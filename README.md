# Sistema de Gestão de RH

Sistema de gestão de Recursos Humanos em **PHP puro** e **MySQL**, com módulos de
Colaboradores, Cargos e Departamentos.

Sem framework e sem Composer: apenas PHP, PDO e CSS próprio.

---

## Funcionalidades

### Autenticação

- Login com senha protegida por `password_hash()` / `password_verify()`
- Exigência de senha forte no cadastro: mínimo de 8 caracteres, com maiúscula,
  minúscula, número e símbolo
- Sessão renovada a cada login (`session_regenerate_id`), com cookie `HttpOnly` e
  `SameSite=Lax`
- Sistema de **uso interno**: não há cadastro público. Novos acessos são criados
  por quem já está autenticado ou pelo script de linha de comando

### Módulo de Colaboradores

- Cadastro com nome, e-mail, telefone, cargo e departamento
- E-mail único, garantido no banco e verificado antes de gravar
- Listagem completa com cargo e departamento
- Edição e exclusão

### Módulo de Cargos

- Cadastro com nome e descrição
- Edição e exclusão, com tela de confirmação
- Cargo com colaboradores vinculados não pode ser excluído, para não apagar em
  silêncio a informação de qual cargo essas pessoas ocupavam

### Módulo de Departamentos

- Cadastro com nome e descrição
- Edição e exclusão, com a mesma proteção de vínculo dos cargos

### Home

- Total de colaboradores, de cargos e de departamentos
- Quantidade de cadastros incompletos (sem cargo ou sem departamento definido)
- Data e hora do último cadastro
- Últimos três colaboradores cadastrados
- Acessos rápidos aos módulos

---

## Requisitos

| Item | Versão |
|---|---|
| PHP | 8.1 ou superior, com extensão `pdo_mysql` |
| MySQL | 5.7 ou superior (testado no 8.0) |
| Servidor web | Apache, Nginx ou o servidor embutido do PHP |

---

## Instalação

### 1. Clonar o repositório

```bash
git clone https://github.com/JussielsonGsilva/sistema_gestao_rh.git
cd sistema_gestao_rh
```

### 2. Criar o banco e o usuário do MySQL

Gere uma senha aleatória — não invente uma:

```bash
openssl rand -base64 24
```

Entre no MySQL como administrador e crie o banco e o usuário, trocando
`SENHA_GERADA` pelo valor do comando acima:

```sql
CREATE DATABASE sistema_gestao_rh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'sistema_gestao_rh'@'localhost' IDENTIFIED BY 'SENHA_GERADA';
GRANT ALL PRIVILEGES ON sistema_gestao_rh.* TO 'sistema_gestao_rh'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Importar a estrutura das tabelas

```bash
mysql -u sistema_gestao_rh -p sistema_gestao_rh < DATABASE.sql
```

### 4. Configurar o arquivo `.env`

```bash
cp .env.example .env
chmod 600 .env
```

Preencha `DB_PASS` com a senha gerada no passo 2 e gere a chave da aplicação:

```bash
openssl rand -hex 32
```

O `chmod 600` não é opcional: por padrão o arquivo nasce legível por qualquer
usuário do sistema, e ele contém a senha do banco.

### 5. Criar o primeiro usuário

```bash
php scripts/criar_usuario.php
```

A senha é digitada de forma oculta e nunca passa por argumento de linha de
comando, que ficaria gravado no histórico do shell.

### 6. Subir o sistema

Para testar localmente:

```bash
php -S localhost:8000
```

Acesse `http://localhost:8000`.

---

## Estrutura do projeto

```
sistema_gestao_rh/
├── app/
│   ├── config/
│   │   ├── ambiente.php     Leitura do .env e log da aplicação
│   │   └── conexao.php      Conexão PDO
│   ├── controllers/
│   │   ├── ColaboradoresController.php
│   │   ├── CargosController.php
│   │   ├── DepartamentosController.php
│   │   ├── LoginController.php
│   │   └── UsuariosController.php
│   ├── servicos/
│   │   ├── csrf.php         Token contra falsificação de requisição
│   │   └── mensagens.php    Mensagens de retorno, por tipo
│   └── views/
│       ├── layout/          header, menu, footer e o layout que os monta
│       ├── colaboradores*.php
│       ├── cargos*.php
│       ├── departamentos*.php
│       ├── login.php, usuarios_cadastrar.php
│       └── home.php, 404.php
├── public/
│   ├── css/estilo.css
│   └── img/
├── scripts/
│   └── criar_usuario.php    Criação do primeiro usuário via CLI
├── DATABASE.sql             Estrutura do banco (somente estrutura)
├── .env.example
└── index.php                Roteador
```

### Roteamento

O `index.php` recebe a rota por `?page=` e separa dois tipos:

- **Rotas de ação** (`*_salvar`, `*_atualizar`, `*_excluir`, `login_validar`,
  `logout`): gravam ou apagam dados, exigem POST com token CSRF e terminam
  redirecionando. Rodam **antes** do layout, porque o layout já imprimiria HTML
  e nenhum `header("Location: ...")` funcionaria depois disso.
- **Rotas de exibição**: passam pelo layout, que monta header, menu e rodapé.

O nome da rota só aceita `[a-z0-9_]`, e o arquivo resolvido precisa estar dentro
da pasta de views. Sem essas duas barreiras, `?page=../config/conexao` escapava
para executar outro arquivo do projeto.

---

## Segurança

- **SQL:** todas as consultas usam prepared statements com parâmetros
- **Senhas:** `password_hash()` com `PASSWORD_DEFAULT`; nunca em texto plano
- **CSRF:** token de 32 bytes por sessão, validado no roteador para toda ação;
  exclusões só por POST
- **XSS:** toda saída vinda do banco passa por `htmlspecialchars()`
- **Sessão:** ID renovado no login, cookie `HttpOnly` e `SameSite=Lax`, `Secure`
  quando a conexão é HTTPS. A sessão guarda apenas id, nome e e-mail — não o
  hash da senha
- **Erros:** detalhes técnicos vão para `logs/aplicacao.log`; o usuário vê
  mensagem genérica
- **Credenciais:** ficam no `.env`, que não é versionado
- **Integridade:** chaves estrangeiras impedem apagar cargo ou departamento que
  ainda tem colaboradores vinculados

### Limitações conhecidas

- **Não há autenticação em dois fatores.** O acesso depende só de e-mail e senha.
- **Não há níveis de permissão.** Qualquer usuário autenticado acessa todos os
  módulos, inclusive o cadastro de novos usuários.
- **A pasta `public/` não é a raiz do servidor.** Numa instalação em produção, o
  ideal é apontar o `DocumentRoot` para uma pasta pública e manter `app/`,
  `config/` e `scripts/` fora do alcance do navegador.

---

## Banco de dados

| Tabela | Conteúdo |
|---|---|
| `usuarios` | Quem acessa o sistema (e-mail único, senha em hash) |
| `colaboradores` | Funcionários, com vínculo opcional a cargo e departamento |
| `cargos` | Funções exercidas pelos colaboradores |
| `departamentos` | Áreas da empresa |

O `DATABASE.sql` versionado contém **apenas estrutura** — nenhum dado e nenhum
usuário administrador com senha embutida, que seria uma credencial padrão
publicada junto com o código.

---

## Próximos passos

Módulos que fazem sentido para um sistema de RH e ainda não existem:

- **Controle de ponto** — marcação de entrada e saída, espelho mensal e total de
  horas por colaborador
- **Férias** — período aquisitivo, saldo de dias e fluxo de solicitação e
  aprovação
- **Níveis de permissão** — separar quem administra usuários de quem apenas
  consulta colaboradores
- **Histórico de cargo** — hoje o sistema guarda apenas o cargo atual; registrar
  as mudanças permitiria acompanhar a evolução de cada colaborador

---

## Hooks do Git

O repositório traz um hook de `pre-commit` em `.githooks/` que aborta o commit se
`.env` ou arquivos de backup (`.bak`, `.old`, `.orig`, `~`) entrarem no stage.

Ative uma vez após clonar:

```bash
git config core.hooksPath .githooks
```

A configuração é local a cada clone — o Git não permite que um repositório ative
hooks sozinho, justamente para que baixar um projeto não execute código na sua
máquina sem você pedir.

O `.gitignore` já evita o acidente comum, mas não protege contra um `git add -f`
distraído. E vale lembrar que ele **não** deixa de rastrear arquivo que já foi
commitado antes de constar na lista: para isso é preciso `git rm --cached`.

---

## Tecnologias

PHP 8 · MySQL 8 · PDO · HTML5 / CSS3 / JavaScript
