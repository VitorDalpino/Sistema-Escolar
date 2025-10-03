<?php

class EscolaController {
    private $model;
    private $localModel;
    
    public function __construct() {
        $this->model = new Escola();
        $this->localModel = new Local();
    }
    
    public function index() {
        $escolas = $this->model->getAll();
        require_once __DIR__ . '/../Views/escola/index.php';
    }
    
    public function create() {
        $locais = $this->localModel->getAll();
        require_once __DIR__ . '/../Views/escola/create.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->nome = $_POST['nome'] ?? '';
            $this->model->cnpj = $_POST['cnpj'] ?? '';
            $this->model->telefone = $_POST['telefone'] ?? '';
            $this->model->email = $_POST['email'] ?? '';
            $this->model->endereco = $_POST['endereco'] ?? '';
            $this->model->cidade = $_POST['cidade'] ?? '';
            $this->model->estado = $_POST['estado'] ?? '';
            $this->model->cep = $_POST['cep'] ?? '';
            $this->model->local_id = !empty($_POST['local_id']) ? $_POST['local_id'] : null;
            $this->model->ativo = isset($_POST['ativo']) ? 1 : 0;
            
            if ($this->model->create()) {
                $_SESSION['success'] = 'Escola criada com sucesso!';
                header('Location: index.php?page=escola');
                exit;
            } else {
                $_SESSION['error'] = 'Erro ao criar escola!';
                header('Location: index.php?page=escola&action=create');
                exit;
            }
        }
    }
    
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $escola = $this->model->getById($id);
        $locais = $this->localModel->getAll();
        
        if (!$escola) {
            $_SESSION['error'] = 'Escola não encontrada!';
            header('Location: index.php?page=escola');
            exit;
        }
        
        require_once __DIR__ . '/../Views/escola/edit.php';
    }
    
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->id = $_POST['id'] ?? 0;
            $this->model->nome = $_POST['nome'] ?? '';
            $this->model->cnpj = $_POST['cnpj'] ?? '';
            $this->model->telefone = $_POST['telefone'] ?? '';
            $this->model->email = $_POST['email'] ?? '';
            $this->model->endereco = $_POST['endereco'] ?? '';
            $this->model->cidade = $_POST['cidade'] ?? '';
            $this->model->estado = $_POST['estado'] ?? '';
            $this->model->cep = $_POST['cep'] ?? '';
            $this->model->local_id = !empty($_POST['local_id']) ? $_POST['local_id'] : null;
            $this->model->ativo = isset($_POST['ativo']) ? 1 : 0;
            
            if ($this->model->update()) {
                $_SESSION['success'] = 'Escola atualizada com sucesso!';
            } else {
                $_SESSION['error'] = 'Erro ao atualizar escola!';
            }
            
            header('Location: index.php?page=escola');
            exit;
        }
    }
    
    public function delete() {
        $id = $_GET['id'] ?? 0;
        
        if ($this->model->delete($id)) {
            $_SESSION['success'] = 'Escola deletada com sucesso!';
        } else {
            $_SESSION['error'] = 'Erro ao deletar escola! Verifique se há registros vinculados.';
        }
        
        header('Location: index.php?page=escola');
        exit;
    }
}
