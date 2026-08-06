<?php

require_once __DIR__ . "/../config/conexao.php";

class ColaboradoresController {

    public static function salvar() {
        global $conexao;

        // 1. Verificar se o email já existe
        $sql = "SELECT id FROM colaboradores WHERE email = :email LIMIT 1";
        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":email", $_POST['email']);
        $stmt->execute();

        if ($stmt->fetch()) {
            definirMensagem("Já existe um colaborador cadastrado com este e-mail!", "erro");
            header("Location: ?page=colaboradores_cadastrar");
            exit;
        }

        // 2. Inserir colaborador
        $sql = "INSERT INTO colaboradores (nome, email, telefone, cargo_id, departamento_id, criado_em)
                VALUES (:nome, :email, :telefone, :cargo_id, :departamento_id, NOW())";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":nome", $_POST['nome']);
        $stmt->bindValue(":email", $_POST['email']);
        $stmt->bindValue(":telefone", $_POST['telefone']);
        $stmt->bindValue(":cargo_id", $_POST['cargo_id'] ?: null);
        $stmt->bindValue(":departamento_id", $_POST['departamento_id'] ?: null);

        if ($stmt->execute()) {
            definirMensagem("Colaborador cadastrado com sucesso!", "sucesso");
        } else {
            definirMensagem("Erro ao cadastrar colaborador!", "erro");
        }

        header("Location: ?page=colaboradores");
        exit;
    }

    public static function listar() {
        global $conexao;

        $sql = "SELECT colaboradores.*, 
                       cargos.nome AS cargo_nome,
                       departamentos.nome AS departamento_nome
                FROM colaboradores
                LEFT JOIN cargos ON cargos.id = colaboradores.cargo_id
                LEFT JOIN departamentos ON departamentos.id = colaboradores.departamento_id
                ORDER BY colaboradores.id DESC";

        $stmt = $conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function excluir($id) {
        global $conexao;

        $sql = "DELETE FROM colaboradores WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public static function buscarPorId($id) {
        global $conexao;

        $sql = "SELECT * FROM colaboradores WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function atualizar($dados) {
        global $conexao;

        // Verificar se o email já existe em outro colaborador
        $sql = "SELECT id FROM colaboradores WHERE email = :email AND id != :id LIMIT 1";
        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":email", $dados['email']);
        $stmt->bindValue(":id", $dados['id']);
        $stmt->execute();

        if ($stmt->fetch()) {
            definirMensagem("Já existe outro colaborador com este e-mail!", "erro");
            header("Location: ?page=colaboradores_editar&id=" . $dados['id']);
            exit;
        }

        // Atualizar colaborador
        $sql = "UPDATE colaboradores 
                SET nome = :nome, 
                    email = :email, 
                    telefone = :telefone,
                    cargo_id = :cargo_id,
                    departamento_id = :departamento_id
                WHERE id = :id";

        $stmt = $conexao->prepare($sql);

        $stmt->bindParam(":id", $dados['id']);
        $stmt->bindParam(":nome", $dados['nome']);
        $stmt->bindParam(":email", $dados['email']);
        $stmt->bindParam(":telefone", $dados['telefone']);
        $stmt->bindValue(":cargo_id", $dados['cargo_id'] ?: null);
        $stmt->bindValue(":departamento_id", $dados['departamento_id'] ?: null);

        if ($stmt->execute()) {
            definirMensagem("Colaborador atualizado com sucesso!", "sucesso");
        } else {
            definirMensagem("Erro ao atualizar colaborador!", "erro");
        }

        header("Location: ?page=colaboradores");
        exit;
    }

    /**
     * Conta quantos colaboradores estão cadastrados.
     *
     * COUNT no banco em vez de count() sobre listar(): a home só precisa
     * do número, e carregar todas as linhas para contá-las cresce junto
     * com a tabela.
     *
     * @return int Total de colaboradores
     */
    public static function contar() {
        global $conexao;

        return (int) $conexao->query("SELECT COUNT(*) FROM colaboradores")->fetchColumn();
    }

    /**
     * Conta colaboradores sem cargo ou sem departamento definido.
     *
     * São cadastros incompletos: o formulário permite deixar os dois
     * campos em branco, e sem esse indicador ninguém percebe.
     *
     * @return array ['sem_cargo' => int, 'sem_departamento' => int]
     */
    public static function contarCadastrosIncompletos() {
        global $conexao;

        $resultado = $conexao->query("
            SELECT
                SUM(cargo_id IS NULL)        AS sem_cargo,
                SUM(departamento_id IS NULL) AS sem_departamento
            FROM colaboradores
        ")->fetch(PDO::FETCH_ASSOC);

        return [
            'sem_cargo'        => (int) ($resultado['sem_cargo'] ?? 0),
            'sem_departamento' => (int) ($resultado['sem_departamento'] ?? 0),
        ];
    }

    public static function ultimoCadastro() {
        global $conexao;

        $sql = "SELECT colaboradores.*, 
                       cargos.nome AS cargo_nome,
                       departamentos.nome AS departamento_nome
                FROM colaboradores
                LEFT JOIN cargos ON cargos.id = colaboradores.cargo_id
                LEFT JOIN departamentos ON departamentos.id = colaboradores.departamento_id
                ORDER BY colaboradores.id DESC
                LIMIT 3";

        $stmt = $conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
