<?php

require_once __DIR__ . "/../config/conexao.php";

class DepartamentosController {

    /* ============================================================
       LISTAR TODOS OS DEPARTAMENTOS
       ============================================================ */
    public static function listar() {
        global $conexao;

        $sql = "SELECT * FROM departamentos ORDER BY id DESC";
        $stmt = $conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ============================================================
       SALVAR NOVO DEPARTAMENTO
       ============================================================ */
    public static function salvar() {
        global $conexao;

        $sql = "INSERT INTO departamentos (nome, descricao, criado_em)
                VALUES (:nome, :descricao, NOW())";

        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":nome", $_POST['nome']);
        $stmt->bindValue(":descricao", $_POST['descricao'] ?? null);

        return $stmt->execute();
    }

    /* ============================================================
       BUSCAR DEPARTAMENTO POR ID
       ============================================================ */
    public static function buscarPorId($id) {
        global $conexao;

        $sql = "SELECT * FROM departamentos WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* ============================================================
       ATUALIZAR DEPARTAMENTO
       ============================================================ */
    public static function atualizar($dados) {
        global $conexao;

        $sql = "UPDATE departamentos 
                SET nome = :nome, descricao = :descricao
                WHERE id = :id";

        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(":id", $dados['id']);
        $stmt->bindParam(":nome", $dados['nome']);
        $stmt->bindParam(":descricao", $dados['descricao']);

        return $stmt->execute();
    }

    /* ============================================================
       EXCLUIR DEPARTAMENTO
       ============================================================ */
    public static function excluir($id) {
        global $conexao;

        $sql = "DELETE FROM departamentos WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    /**
     * Conta quantos registros existem em departamentos.
     *
     * @return int Total de departamentos
     */
    public static function contar() {
        global $conexao;

        return (int) $conexao->query("SELECT COUNT(*) FROM departamentos")->fetchColumn();
    }
}
