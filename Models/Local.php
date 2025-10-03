<?php

class Local {
    private $pdo;
    
    public $id;
    public $nome;
    public $tipo;
    public $capacidade;
    public $andar;
    public $descricao;
    public $ativo;
    
    public function __construct() {
        $this->pdo = Database::getConnection();
    }
    
    public function getAll() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM local ORDER BY nome ASC");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar locais: " . $e->getMessage());
            return [];
        }
    }
    
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM local WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao buscar local: " . $e->getMessage());
            return false;
        }
    }
    
    public function create() {
        try {
            $sql = "INSERT INTO local (nome, tipo, capacidade, andar, descricao, ativo) 
                    VALUES (:nome, :tipo, :capacidade, :andar, :descricao, :ativo)";
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindParam(':nome', $this->nome);
            $stmt->bindParam(':tipo', $this->tipo);
            $stmt->bindParam(':capacidade', $this->capacidade, PDO::PARAM_INT);
            $stmt->bindParam(':andar', $this->andar);
            $stmt->bindParam(':descricao', $this->descricao);
            $stmt->bindParam(':ativo', $this->ativo, PDO::PARAM_BOOL);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao criar local: " . $e->getMessage());
            return false;
        }
    }
    
    public function update() {
        try {
            $sql = "UPDATE local 
                    SET nome = :nome, tipo = :tipo, capacidade = :capacidade, 
                        andar = :andar, descricao = :descricao, ativo = :ativo 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            $stmt->bindParam(':nome', $this->nome);
            $stmt->bindParam(':tipo', $this->tipo);
            $stmt->bindParam(':capacidade', $this->capacidade, PDO::PARAM_INT);
            $stmt->bindParam(':andar', $this->andar);
            $stmt->bindParam(':descricao', $this->descricao);
            $stmt->bindParam(':ativo', $this->ativo, PDO::PARAM_BOOL);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar local: " . $e->getMessage());
            return false;
        }
    }
    
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM local WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao deletar local: " . $e->getMessage());
            return false;
        }
    }
}
