<?php ob_start(); ?>

<div class="page-header">
    <h1>➕ Nova Pessoa</h1>
    <a href="index.php?page=pessoa" class="btn btn-primary">← Voltar</a>
</div>

<div class="card">
    <form action="index.php?page=pessoa&action=store" method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="cpf">CPF *</label>
                <input type="text" id="cpf" name="cpf" class="form-control" maxlength="14" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="tipo">Tipo *</label>
                <select id="tipo" name="tipo" class="form-control" required>
                    <option value="aluno">Aluno</option>
                    <option value="professor">Professor</option>
                    <option value="funcionario">Funcionário</option>
                    <option value="responsavel">Responsável</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento</label>
                <input type="date" id="data_nascimento" name="data_nascimento" class="form-control">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" class="form-control">
            </div>
        </div>
        
        <div class="form-group">
            <label for="endereco">Endereço</label>
            <input type="text" id="endereco" name="endereco" class="form-control">
        </div>
        
        <div class="form-group">
            <label for="escola_id">Escola</label>
            <select id="escola_id" name="escola_id" class="form-control">
                <option value="">Selecione...</option>
                <?php foreach ($escolas as $escola): ?>
                    <option value="<?php echo $escola['id']; ?>"><?php echo htmlspecialchars($escola['nome']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="checkbox-group">
            <input type="checkbox" id="ativo" name="ativo" checked>
            <label for="ativo">Ativo</label>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="index.php?page=pessoa" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
$pageTitle = 'Nova Pessoa - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
