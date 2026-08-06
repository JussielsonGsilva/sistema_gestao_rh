<?php
require_once __DIR__ . "/../config/conexao.php";

class CargosController {

    public static function listar() {
        global $conexao;

        $sql = "SELECT * FROM cargos ORDER BY id DESC";
        $stmt = $conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function salvar() {
    global $conexao;

    $sql = "INSERT INTO cargos (nome, descricao, criado_em)
            VALUES (:nome, :descricao, NOW())";

    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(":nome", $_POST['nome']);
    $stmt->bindValue(":descricao", $_POST['descricao']);
    $stmt->execute();
    }

    public static function buscarPorId($id) {
    global $conexao;

    $sql = "SELECT * FROM cargos WHERE id = :id LIMIT 1";
    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(":id", $id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function atualizar() {
    global $conexao;

    $sql = "UPDATE cargos 
            SET nome = :nome, descricao = :descricao 
            WHERE id = :id";

    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(":nome", $_POST['nome']);
    $stmt->bindValue(":descricao", $_POST['descricao']);
    $stmt->bindValue(":id", $_POST['id']);
    $stmt->execute();
    }

    /**
     * Exclui um cargo.
     *
     * @param  int  $id ID do cargo
     * @return bool     true quando a exclusão foi executada
     */
    public static function excluir($id) {
        global $conexao;

        $sql = "DELETE FROM cargos WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(":id", $id);

        return $stmt->execute();
    }


    /**
     * Conta quantos registros existem em cargos.
     *
     * @return int Total de cargos
     */
    public static function contar() {
        global $conexao;

        return (int) $conexao->query("SELECT COUNT(*) FROM cargos")->fetchColumn();
    }
}
