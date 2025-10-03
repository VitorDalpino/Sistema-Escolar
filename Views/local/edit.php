<?php ob_start(); ?>

<div class="page-header">
    <h1>✏️ Editar Local</h1>
    <a href="index.php?page=local" class="btn btn-primary">← Voltar</a>
</div>

<div class="card">
    <form action="index.php?page=local&action=update" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($local['id']); ?>">
        
        <div class="form-row">
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?php echo htmlspecialchars($local['nome']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="tipo">Tipo *</label>
                <select id="tipo" name="tipo" class="form-control" required>
                    <option value="sala" <?php echo $local['tipo'] == 'sala' ? 'selected' : ''; ?>>Sala</option>
                    <option value="predio" <?php echo $local['tipo'] == 'predio' ? 'selected' : ''; ?>>Prédio</option>
                    <option value="laboratorio" <?php echo $local['tipo'] == 'laboratorio' ? 'selected' : ''; ?>>Laboratório</option>
                    <option value="biblioteca" <?php echo $local['tipo'] == 'biblioteca' ? 'selected' : ''; ?>>Biblioteca</option>
                    <option value="quadra" <?php echo $local['tipo'] == 'quadra' ? 'selected' : ''; ?>>Quadra</option>
                    <option value="outro" <?php echo $local['tipo'] == 'outro' ? 'selected' : ''; ?>>Outro</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="capacidade">Capacidade</label>
                <input type="number" id="capacidade" name="capacidade" class="form-control" value="<?php echo htmlspecialchars($local['capacidade']); ?>" min="0">
            </div>
            
            <div class="form-group">
                <label for="andar">Andar</label>
                <input type="text" id="andar" name="andar" class="form-control" value="<?php echo htmlspecialchars($local['andar'] ?? ''); ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" class="form-control" rows="4"><?php echo htmlspecialchars($local['descricao'] ?? ''); ?></textarea>
        </div>
        
        <div class="checkbox-group">
            <input type="checkbox" id="ativo" name="ativo" <?php echo $local['ativo'] ? 'checked' : ''; ?>>
            <label for="ativo">Ativo</label>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Atualizar</button>
            <a href="index.php?page=local" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
$pageTitle = 'Editar Local - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
