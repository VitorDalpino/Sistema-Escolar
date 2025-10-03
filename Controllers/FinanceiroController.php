<?php

class FinanceiroController {
    private $model;
    private $pessoaModel;
    private $escolaModel;
    
    public function __construct() {
        $this->model = new Financeiro();
        $this->pessoaModel = new Pessoa();
        $this->escolaModel = new Escola();
    }
    
    public function index() {
        $transacoes = $this->model->getAll();
        $saldo = $this->model->calcularSaldo();
        require_once __DIR__ . '/../Views/financeiro/index.php';
    }
    
    public function create() {
        $pessoas = $this->pessoaModel->getAll();
        $escolas = $this->escolaModel->getAll();
        require_once __DIR__ . '/../Views/financeiro/create.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->descricao = $_POST['descricao'] ?? '';
            $this->model->tipo = $_POST['tipo'] ?? 'receita';
            $this->model->categoria = $_POST['categoria'] ?? '';
            $this->model->valor = $_POST['valor'] ?? 0;
            $this->model->data_transacao = $_POST['data_transacao'] ?? date('Y-m-d');
            $this->model->pessoa_id = !empty($_POST['pessoa_id']) ? $_POST['pessoa_id'] : null;
            $this->model->escola_id = !empty($_POST['escola_id']) ? $_POST['escola_id'] : null;
            $this->model->forma_pagamento = $_POST['forma_pagamento'] ?? 'dinheiro';
            $this->model->status = $_POST['status'] ?? 'pendente';
            $this->model->observacao = $_POST['observacao'] ?? '';
            
            if ($this->model->create()) {
                $_SESSION['success'] = 'Transação criada com sucesso!';
                header('Location: index.php?page=financeiro');
                exit;
            } else {
                $_SESSION['error'] = 'Erro ao criar transação!';
                header('Location: index.php?page=financeiro&action=create');
                exit;
            }
        }
    }
    
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $transacao = $this->model->getById($id);
        $pessoas = $this->pessoaModel->getAll();
        $escolas = $this->escolaModel->getAll();
        
        if (!$transacao) {
            $_SESSION['error'] = 'Transação não encontrada!';
            header('Location: index.php?page=financeiro');
            exit;
        }
        
        require_once __DIR__ . '/../Views/financeiro/edit.php';
    }
    
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->id = $_POST['id'] ?? 0;
            $this->model->descricao = $_POST['descricao'] ?? '';
            $this->model->tipo = $_POST['tipo'] ?? 'receita';
            $this->model->categoria = $_POST['categoria'] ?? '';
            $this->model->valor = $_POST['valor'] ?? 0;
            $this->model->data_transacao = $_POST['data_transacao'] ?? date('Y-m-d');
            $this->model->pessoa_id = !empty($_POST['pessoa_id']) ? $_POST['pessoa_id'] : null;
            $this->model->escola_id = !empty($_POST['escola_id']) ? $_POST['escola_id'] : null;
            $this->model->forma_pagamento = $_POST['forma_pagamento'] ?? 'dinheiro';
            $this->model->status = $_POST['status'] ?? 'pendente';
            $this->model->observacao = $_POST['observacao'] ?? '';
            
            if ($this->model->update()) {
                $_SESSION['success'] = 'Transação atualizada com sucesso!';
            } else {
                $_SESSION['error'] = 'Erro ao atualizar transação!';
            }
            
            header('Location: index.php?page=financeiro');
            exit;
        }
    }
    
    public function delete() {
        $id = $_GET['id'] ?? 0;
        
        if ($this->model->delete($id)) {
            $_SESSION['success'] = 'Transação deletada com sucesso!';
        } else {
            $_SESSION['error'] = 'Erro ao deletar transação!';
        }
        
        header('Location: index.php?page=financeiro');
        exit;
    }
}
