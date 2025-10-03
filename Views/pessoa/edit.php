<?php ob_start(); ?>

<div class="page-header">
    <h1>✏️ Editar Pessoa</h1>
    <a href="index.php?page=pessoa" class="btn btn-primary">← Voltar</a>
</div>

<div class="card">
    <form action="index.php?page=pessoa&action=update" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($pessoa['id']); ?>">
        
        <div class="form-row">
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?php echo htmlspecialchars($pessoa['nome']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="cpf">CPF *</label>
                <input type="text" id="cpf" name="cpf" class="form-control" value="<?php echo htmlspecialchars($pessoa['cpf']); ?>" maxlength="14" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="tipo">Tipo *</label>
                <select id="tipo" name="tipo" class="form-control" required>
                    <option value="aluno" <?php echo $pessoa['tipo'] == 'aluno' ? 'selected' : ''; ?>>Aluno</option>
                    <option value="professor" <?php echo $pessoa['tipo'] == 'professor' ? 'selected' : ''; ?>>Professor</option>
                    <option value="funcionario" <?php echo $pessoa['tipo'] == 'funcionario' ? 'selected' : ''; ?>>Funcionário</option>
                    <option value="responsavel" <?php echo $pessoa['tipo'] == 'responsavel' ? 'selected' : ''; ?>>Responsável</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento</label>
                <input type="date" id="data_nascimento" name="data_nascimento" class="form-control" value="<?php echo htmlspecialchars($pessoa['data_nascimento'] ?? ''); ?>">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" class="form-control" value="<?php echo htmlspecialchars($pessoa['telefone'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($pessoa['email'] ?? ''); ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="endereco">Endereço</label>
            <input type="text" id="endereco" name="endereco" class="form-control" value="<?php echo htmlspecialchars($pessoa['endereco'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="escola_id">Escola</label>
            <select id="escola_id" name="escola_id" class="form-control">
                <option value="">Selecione...</option>
                <?php foreach ($escolas as $escola): ?>
                    <option value="<?php echo $escola['id']; ?>" <?php echo ($pessoa['escola_id'] == $escola['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($escola['nome']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="checkbox-group">
            <input type="checkbox" id="ativo" name="ativo" <?php echo $pessoa['ativo'] ? 'checked' : ''; ?>>
            <label for="ativo">Ativo</label>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Atualizar</button>
            <a href="index.php?page=pessoa" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
$pageTitle = 'Editar Pessoa - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
