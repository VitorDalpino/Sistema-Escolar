<?php

class Financeiro {
    private $pdo;
    
    public $id;
    public $descricao;
    public $tipo;
    public $categoria;
    public $valor;
    public $data_transacao;
    public $pessoa_id;
    public $escola_id;
    public $forma_pagamento;
    public $status;
    public $observacao;
    
    public function __construct() {
        $this->pdo = Database::getConnection();
    }
    
    public function getAll() {
        try {
            $sql = "SELECT f.*, p.nome as pessoa_nome, e.nome as escola_nome 
                    FROM financeiro f 
                    LEFT JOIN pessoa p ON f.pessoa_id = p.id 
                    LEFT JOIN escola e ON f.escola_id = e.id 
                    ORDER BY f.data_transacao DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar transações: " . $e->getMessage());
            return [];
        }
    }
    
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM financeiro WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao buscar transação: " . $e->getMessage());
            return false;
        }
    }
    
    public function create() {
        try {
            $sql = "INSERT INTO financeiro (descricao, tipo, categoria, valor, data_transacao, pessoa_id, escola_id, forma_pagamento, status, observacao) 
                    VALUES (:descricao, :tipo, :categoria, :valor, :data_transacao, :pessoa_id, :escola_id, :forma_pagamento, :status, :observacao)";
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindParam(':descricao', $this->descricao);
            $stmt->bindParam(':tipo', $this->tipo);
            $stmt->bindParam(':categoria', $this->categoria);
            $stmt->bindParam(':valor', $this->valor);
            $stmt->bindParam(':data_transacao', $this->data_transacao);
            $stmt->bindParam(':pessoa_id', $this->pessoa_id, PDO::PARAM_INT);
            $stmt->bindParam(':escola_id', $this->escola_id, PDO::PARAM_INT);
            $stmt->bindParam(':forma_pagamento', $this->forma_pagamento);
            $stmt->bindParam(':status', $this->status);
            $stmt->bindParam(':observacao', $this->observacao);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao criar transação: " . $e->getMessage());
            return false;
        }
    }
    
    public function update() {
        try {
            $sql = "UPDATE financeiro 
                    SET descricao = :descricao, tipo = :tipo, categoria = :categoria, valor = :valor, 
                        data_transacao = :data_transacao, pessoa_id = :pessoa_id, escola_id = :escola_id, 
                        forma_pagamento = :forma_pagamento, status = :status, observacao = :observacao 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            $stmt->bindParam(':descricao', $this->descricao);
            $stmt->bindParam(':tipo', $this->tipo);
            $stmt->bindParam(':categoria', $this->categoria);
            $stmt->bindParam(':valor', $this->valor);
            $stmt->bindParam(':data_transacao', $this->data_transacao);
            $stmt->bindParam(':pessoa_id', $this->pessoa_id, PDO::PARAM_INT);
            $stmt->bindParam(':escola_id', $this->escola_id, PDO::PARAM_INT);
            $stmt->bindParam(':forma_pagamento', $this->forma_pagamento);
            $stmt->bindParam(':status', $this->status);
            $stmt->bindParam(':observacao', $this->observacao);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar transação: " . $e->getMessage());
            return false;
        }
    }
    
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM financeiro WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao deletar transação: " . $e->getMessage());
            return false;
        }
    }
    
    public function calcularSaldo() {
        try {
            $sql = "SELECT 
                        SUM(CASE WHEN tipo = 'receita' THEN valor ELSE 0 END) as receitas,
                        SUM(CASE WHEN tipo = 'despesa' THEN valor ELSE 0 END) as despesas
                    FROM financeiro 
                    WHERE status = 'pago'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $resultado = $stmt->fetch();
            
            return ($resultado['receitas'] ?? 0) - ($resultado['despesas'] ?? 0);
        } catch (PDOException $e) {
            error_log("Erro ao calcular saldo: " . $e->getMessage());
            return 0;
        }
    }
}
