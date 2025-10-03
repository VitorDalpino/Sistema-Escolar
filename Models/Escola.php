<?php

class Escola {
    private $pdo;
    
    public $id;
    public $nome;
    public $cnpj;
    public $telefone;
    public $email;
    public $endereco;
    public $cidade;
    public $estado;
    public $cep;
    public $local_id;
    public $ativo;
    
    public function __construct() {
        $this->pdo = Database::getConnection();
    }
    
    public function getAll() {
        try {
            $sql = "SELECT e.*, l.nome as local_nome 
                    FROM escola e 
                    LEFT JOIN local l ON e.local_id = l.id 
                    ORDER BY e.nome ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar escolas: " . $e->getMessage());
            return [];
        }
    }
    
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM escola WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao buscar escola: " . $e->getMessage());
            return false;
        }
    }
    
    public function create() {
        try {
            $sql = "INSERT INTO escola (nome, cnpj, telefone, email, endereco, cidade, estado, cep, local_id, ativo) 
                    VALUES (:nome, :cnpj, :telefone, :email, :endereco, :cidade, :estado, :cep, :local_id, :ativo)";
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindParam(':nome', $this->nome);
            $stmt->bindParam(':cnpj', $this->cnpj);
            $stmt->bindParam(':telefone', $this->telefone);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':endereco', $this->endereco);
            $stmt->bindParam(':cidade', $this->cidade);
            $stmt->bindParam(':estado', $this->estado);
            $stmt->bindParam(':cep', $this->cep);
            $stmt->bindParam(':local_id', $this->local_id, PDO::PARAM_INT);
            $stmt->bindParam(':ativo', $this->ativo, PDO::PARAM_BOOL);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao criar escola: " . $e->getMessage());
            return false;
        }
    }
    
    public function update() {
        try {
            $sql = "UPDATE escola 
                    SET nome = :nome, cnpj = :cnpj, telefone = :telefone, email = :email, 
                        endereco = :endereco, cidade = :cidade, estado = :estado, cep = :cep, 
                        local_id = :local_id, ativo = :ativo 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            $stmt->bindParam(':nome', $this->nome);
            $stmt->bindParam(':cnpj', $this->cnpj);
            $stmt->bindParam(':telefone', $this->telefone);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':endereco', $this->endereco);
            $stmt->bindParam(':cidade', $this->cidade);
            $stmt->bindParam(':estado', $this->estado);
            $stmt->bindParam(':cep', $this->cep);
            $stmt->bindParam(':local_id', $this->local_id, PDO::PARAM_INT);
            $stmt->bindParam(':ativo', $this->ativo, PDO::PARAM_BOOL);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar escola: " . $e->getMessage());
            return false;
        }
    }
    
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM escola WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao deletar escola: " . $e->getMessage());
            return false;
        }
    }
}
