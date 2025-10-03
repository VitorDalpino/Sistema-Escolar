<?php

class LocalController {
    private $model;
    
    public function __construct() {
        $this->model = new Local();
    }
    
    public function index() {
        $locais = $this->model->getAll();
        require_once __DIR__ . '/../Views/local/index.php';
    }
    
    public function create() {
        require_once __DIR__ . '/../Views/local/create.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->nome = $_POST['nome'] ?? '';
            $this->model->tipo = $_POST['tipo'] ?? 'outro';
            $this->model->capacidade = $_POST['capacidade'] ?? 0;
            $this->model->andar = $_POST['andar'] ?? '';
            $this->model->descricao = $_POST['descricao'] ?? '';
            $this->model->ativo = isset($_POST['ativo']) ? 1 : 0;
            
            if ($this->model->create()) {
                $_SESSION['success'] = 'Local criado com sucesso!';
                header('Location: index.php?page=local');
                exit;
            } else {
                $_SESSION['error'] = 'Erro ao criar local!';
                header('Location: index.php?page=local&action=create');
                exit;
            }
        }
    }
    
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $local = $this->model->getById($id);
        
        if (!$local) {
            $_SESSION['error'] = 'Local não encontrado!';
            header('Location: index.php?page=local');
            exit;
        }
        
        require_once __DIR__ . '/../Views/local/edit.php';
    }
    
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->id = $_POST['id'] ?? 0;
            $this->model->nome = $_POST['nome'] ?? '';
            $this->model->tipo = $_POST['tipo'] ?? 'outro';
            $this->model->capacidade = $_POST['capacidade'] ?? 0;
            $this->model->andar = $_POST['andar'] ?? '';
            $this->model->descricao = $_POST['descricao'] ?? '';
            $this->model->ativo = isset($_POST['ativo']) ? 1 : 0;
            
            if ($this->model->update()) {
                $_SESSION['success'] = 'Local atualizado com sucesso!';
            } else {
                $_SESSION['error'] = 'Erro ao atualizar local!';
            }
            
            header('Location: index.php?page=local');
            exit;
        }
    }
    
    public function delete() {
        $id = $_GET['id'] ?? 0;
        
        if ($this->model->delete($id)) {
            $_SESSION['success'] = 'Local deletado com sucesso!';
        } else {
            $_SESSION['error'] = 'Erro ao deletar local! Verifique se há registros vinculados.';
        }
        
        header('Location: index.php?page=local');
        exit;
    }
}
