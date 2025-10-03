<?php

class PessoaController {
    private $model;
    private $escolaModel;
    
    public function __construct() {
        $this->model = new Pessoa();
        $this->escolaModel = new Escola();
    }
    
    public function index() {
        $pessoas = $this->model->getAll();
        require_once __DIR__ . '/../Views/pessoa/index.php';
    }
    
    public function create() {
        $escolas = $this->escolaModel->getAll();
        require_once __DIR__ . '/../Views/pessoa/create.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->nome = $_POST['nome'] ?? '';
            $this->model->cpf = $_POST['cpf'] ?? '';
            $this->model->tipo = $_POST['tipo'] ?? 'aluno';
            $this->model->data_nascimento = $_POST['data_nascimento'] ?? null;
            $this->model->telefone = $_POST['telefone'] ?? '';
            $this->model->email = $_POST['email'] ?? '';
            $this->model->endereco = $_POST['endereco'] ?? '';
            $this->model->escola_id = !empty($_POST['escola_id']) ? $_POST['escola_id'] : null;
            $this->model->ativo = isset($_POST['ativo']) ? 1 : 0;
            
            if ($this->model->create()) {
                $_SESSION['success'] = 'Pessoa criada com sucesso!';
                header('Location: index.php?page=pessoa');
                exit;
            } else {
                $_SESSION['error'] = 'Erro ao criar pessoa!';
                header('Location: index.php?page=pessoa&action=create');
                exit;
            }
        }
    }
    
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $pessoa = $this->model->getById($id);
        $escolas = $this->escolaModel->getAll();
        
        if (!$pessoa) {
            $_SESSION['error'] = 'Pessoa não encontrada!';
            header('Location: index.php?page=pessoa');
            exit;
        }
        
        require_once __DIR__ . '/../Views/pessoa/edit.php';
    }
    
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->id = $_POST['id'] ?? 0;
            $this->model->nome = $_POST['nome'] ?? '';
            $this->model->cpf = $_POST['cpf'] ?? '';
            $this->model->tipo = $_POST['tipo'] ?? 'aluno';
            $this->model->data_nascimento = $_POST['data_nascimento'] ?? null;
            $this->model->telefone = $_POST['telefone'] ?? '';
            $this->model->email = $_POST['email'] ?? '';
            $this->model->endereco = $_POST['endereco'] ?? '';
            $this->model->escola_id = !empty($_POST['escola_id']) ? $_POST['escola_id'] : null;
            $this->model->ativo = isset($_POST['ativo']) ? 1 : 0;
            
            if ($this->model->update()) {
                $_SESSION['success'] = 'Pessoa atualizada com sucesso!';
            } else {
                $_SESSION['error'] = 'Erro ao atualizar pessoa!';
            }
            
            header('Location: index.php?page=pessoa');
            exit;
        }
    }
    
    public function delete() {
        $id = $_GET['id'] ?? 0;
        
        if ($this->model->delete($id)) {
            $_SESSION['success'] = 'Pessoa deletada com sucesso!';
        } else {
            $_SESSION['error'] = 'Erro ao deletar pessoa! Verifique se há registros vinculados.';
        }
        
        header('Location: index.php?page=pessoa');
        exit;
    }
}
