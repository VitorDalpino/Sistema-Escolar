<?php

class Pessoa {
    private $pdo;
    
    public $id;
    public $nome;
    public $cpf;
    public $tipo;
    public $data_nascimento;
    public $telefone;
    public $email;
    public $endereco;
    public $escola_id;
    public $ativo;
    
    public function __construct() {
        $this->pdo = Database::getConnection();
    }
    
    public function getAll() {
        try {
            $sql = "SELECT p.*, e.nome as escola_nome 
                    FROM pessoa p 
                    LEFT JOIN escola e ON p.escola_id = e.id 
                    ORDER BY p.nome ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar pessoas: " . $e->getMessage());
            return [];
        }
    }
    
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM pessoa WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao buscar pessoa: " . $e->getMessage());
            return false;
        }
    }
    
    public function create() {
        try {
            $sql = "INSERT INTO pessoa (nome, cpf, tipo, data_nascimento, telefone, email, endereco, escola_id, ativo) 
                    VALUES (:nome, :cpf, :tipo, :data_nascimento, :telefone, :email, :endereco, :escola_id, :ativo)";
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindParam(':nome', $this->nome);
            $stmt->bindParam(':cpf', $this->cpf);
            $stmt->bindParam(':tipo', $this->tipo);
            $stmt->bindParam(':data_nascimento', $this->data_nascimento);
            $stmt->bindParam(':telefone', $this->telefone);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':endereco', $this->endereco);
            $stmt->bindParam(':escola_id', $this->escola_id, PDO::PARAM_INT);
            $stmt->bindParam(':ativo', $this->ativo, PDO::PARAM_BOOL);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao criar pessoa: " . $e->getMessage());
            return false;
        }
    }
    
    public function update() {
        try {
            $sql = "UPDATE pessoa 
                    SET nome = :nome, cpf = :cpf, tipo = :tipo, data_nascimento = :data_nascimento, 
                        telefone = :telefone, email = :email, endereco = :endereco, 
                        escola_id = :escola_id, ativo = :ativo 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            $stmt->bindParam(':nome', $this->nome);
            $stmt->bindParam(':cpf', $this->cpf);
            $stmt->bindParam(':tipo', $this->tipo);
            $stmt->bindParam(':data_nascimento', $this->data_nascimento);
            $stmt->bindParam(':telefone', $this->telefone);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':endereco', $this->endereco);
            $stmt->bindParam(':escola_id', $this->escola_id, PDO::PARAM_INT);
            $stmt->bindParam(':ativo', $this->ativo, PDO::PARAM_BOOL);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar pessoa: " . $e->getMessage());
            return false;
        }
    }
    
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM pessoa WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao deletar pessoa: " . $e->getMessage());
            return false;
        }
    }
}
