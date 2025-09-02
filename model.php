<?php
require_once "conexao.php";

class Produto {
    public static function cadastrar($codigo, $produto, $data_validade, $preco) {
        global $pdo;
        try {
            $sql = "INSERT INTO produtos (codigo, produto, data_validade, preco) 
                    VALUES (:codigo, :produto, :data_validade, :preco)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":codigo", $codigo);
            $stmt->bindParam(":produto", $produto);
            $stmt->bindParam(":data_validade", $data_validade);
            $stmt->bindParam(":preco", $preco);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function listar() {
        global $pdo;
        try {
            $sql = "SELECT * FROM produtos";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}
