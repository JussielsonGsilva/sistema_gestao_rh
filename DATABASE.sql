-- =====================================================================
-- Sistema de Gestão de RH — estrutura do banco de dados
--
-- Contém APENAS a estrutura (CREATE TABLE / índices / chaves).
-- Nenhum dado real e nenhum usuário administrador com senha embutida.
-- Para criar o primeiro usuário, use scripts/criar_usuario.php, que pede
-- a senha de forma oculta no terminal.
--
-- Como importar:
--   mysql -u <usuario> -p sistema_gestao_rh < DATABASE.sql
-- =====================================================================

-- utf8mb4 e não o utf8 antigo do MySQL: aquele guarda no máximo 3 bytes
-- por caractere e quebra em emojis.
CREATE DATABASE IF NOT EXISTS sistema_gestao_rh
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sistema_gestao_rh;

-- ---------------------------------------------------------------------
-- usuarios — quem acessa o sistema (não confundir com colaboradores)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(120) NOT NULL,
    -- UNIQUE porque é a credencial de login: dois usuários com o mesmo
    -- e-mail tornariam o login ambíguo. A checagem em PHP sozinha não
    -- basta, já que duas requisições simultâneas passariam por ela.
    email     VARCHAR(180) NOT NULL UNIQUE,
    -- 255 caracteres: password_hash() com bcrypt gera 60, mas o PHP
    -- recomenda 255 porque PASSWORD_DEFAULT pode mudar de algoritmo.
    senha     VARCHAR(255) NOT NULL,
    criado_em DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- cargos — funções exercidas pelos colaboradores
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS cargos (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(120) NOT NULL,
    descricao TEXT         NULL,
    criado_em DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_cargos_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- departamentos — áreas da empresa
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS departamentos (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(120) NOT NULL,
    descricao TEXT         NULL,
    criado_em DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_departamentos_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- colaboradores — funcionários cadastrados no RH
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS colaboradores (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(120) NOT NULL,
    -- UNIQUE: os controllers já recusam e-mail repetido em PHP, mas duas
    -- requisições simultâneas passariam pela checagem ao mesmo tempo.
    email           VARCHAR(180) NOT NULL UNIQUE,
    telefone        VARCHAR(20)  NULL,
    -- NULL permitido: o formulário aceita colaborador sem cargo ou sem
    -- departamento definido, e os controllers gravam null nesse caso.
    cargo_id        INT UNSIGNED NULL DEFAULT NULL,
    departamento_id INT UNSIGNED NULL DEFAULT NULL,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_colaboradores_cargo (cargo_id),
    INDEX idx_colaboradores_departamento (departamento_id),

    -- ON DELETE RESTRICT: excluir um cargo ou departamento que ainda tem
    -- gente vinculada é recusado. A alternativa (SET NULL) deixaria os
    -- colaboradores sem cargo em silêncio, e como o sistema não guarda
    -- histórico de cargo, a informação sumiria sem ninguém perceber.
    -- O bloqueio só acontece quando há vínculo, ou seja, exatamente
    -- quando apagar é uma decisão que merece ser pensada.
    CONSTRAINT fk_colaboradores_cargo
        FOREIGN KEY (cargo_id) REFERENCES cargos(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_colaboradores_departamento
        FOREIGN KEY (departamento_id) REFERENCES departamentos(id)
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
