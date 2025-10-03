<?php

require_once __DIR__ . '/config/config.php';

try {
    $page = $_GET['page'] ?? 'dashboard';
    $action = $_GET['action'] ?? 'index';
    
    switch ($page) {
        case 'dashboard':
            $localModel = new Local();
            $escolaModel = new Escola();
            $pessoaModel = new Pessoa();
            $financeiroModel = new Financeiro();
            
            $stats = [];
            $stats['total_locais'] = count($localModel->getAll());
            $stats['total_escolas'] = count($escolaModel->getAll());
            $stats['total_pessoas'] = count($pessoaModel->getAll());
            $stats['saldo'] = $financeiroModel->calcularSaldo();
            
            $pdo = Database::getConnection();
            $stmt = $pdo->query("SELECT tipo, COUNT(*) as total FROM pessoa WHERE ativo = 1 GROUP BY tipo");
            $tipos = $stmt->fetchAll();
            
            $stats['alunos'] = 0;
            $stats['professores'] = 0;
            $stats['funcionarios'] = 0;
            $stats['responsaveis'] = 0;
            
            foreach ($tipos as $tipo) {
                $stats[$tipo['tipo'] . 's'] = $tipo['total'];
            }
            
            $stmt = $pdo->query("SELECT 
                SUM(CASE WHEN tipo = 'receita' AND status = 'pago' THEN valor ELSE 0 END) as receitas,
                SUM(CASE WHEN tipo = 'despesa' AND status = 'pago' THEN valor ELSE 0 END) as despesas
                FROM financeiro");
            $financeiro = $stmt->fetch();
            $stats['receitas'] = $financeiro['receitas'] ?? 0;
            $stats['despesas'] = $financeiro['despesas'] ?? 0;
            
            $stmt = $pdo->query("SELECT * FROM financeiro WHERE status = 'pendente' ORDER BY data_transacao ASC");
            $stats['pendentes'] = $stmt->fetchAll();
            
            require_once __DIR__ . '/Views/dashboard.php';
            break;
            
        case 'local':
            $controller = new LocalController();
            
            switch ($action) {
                case 'create':
                    $controller->create();
                    break;
                case 'store':
                    $controller->store();
                    break;
                case 'edit':
                    $controller->edit();
                    break;
                case 'update':
                    $controller->update();
                    break;
                case 'delete':
                    $controller->delete();
                    break;
                default:
                    $controller->index();
                    break;
            }
            break;
            
        case 'escola':
            $controller = new EscolaController();
            
            switch ($action) {
                case 'create':
                    $controller->create();
                    break;
                case 'store':
                    $controller->store();
                    break;
                case 'edit':
                    $controller->edit();
                    break;
                case 'update':
                    $controller->update();
                    break;
                case 'delete':
                    $controller->delete();
                    break;
                default:
                    $controller->index();
                    break;
            }
            break;
            
        case 'pessoa':
            $controller = new PessoaController();
            
            switch ($action) {
                case 'create':
                    $controller->create();
                    break;
                case 'store':
                    $controller->store();
                    break;
                case 'edit':
                    $controller->edit();
                    break;
                case 'update':
                    $controller->update();
                    break;
                case 'delete':
                    $controller->delete();
                    break;
                default:
                    $controller->index();
                    break;
            }
            break;
            
        case 'financeiro':
            $controller = new FinanceiroController();
            
            switch ($action) {
                case 'create':
                    $controller->create();
                    break;
                case 'store':
                    $controller->store();
                    break;
                case 'edit':
                    $controller->edit();
                    break;
                case 'update':
                    $controller->update();
                    break;
                case 'delete':
                    $controller->delete();
                    break;
                default:
                    $controller->index();
                    break;
            }
            break;
            
        default:
            header('Location: index.php');
            exit;
    }
    
} catch (PDOException $e) {
    $_SESSION['error'] = 'Erro de conexão com o banco de dados. Verifique as configurações.';
    error_log("Erro PDO: " . $e->getMessage());
    
    echo "<!DOCTYPE html>
    <html lang='pt-BR'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Erro - Sistema Escolar</title>
        <style>
            body { font-family: Arial, sans-serif; background: #ecf0f1; padding: 50px; text-align: center; }
            .error-box { background: white; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            h1 { color: #e74c3c; }
            p { color: #2c3e50; margin: 20px 0; }
            .btn { display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
        </style>
    </head>
    <body>
        <div class='error-box'>
            <h1>⚠️ Erro de Conexão</h1>
            <p>Não foi possível conectar ao banco de dados.</p>
            <p>Por favor, verifique as configurações em <code>config/database.php</code> e certifique-se de que o banco de dados foi criado.</p>
            <a href='index.php' class='btn'>Tentar Novamente</a>
        </div>
    </body>
    </html>";
    
} catch (Exception $e) {
    $_SESSION['error'] = 'Ocorreu um erro inesperado.';
    error_log("Erro: " . $e->getMessage());
    header('Location: index.php');
    exit;
}
