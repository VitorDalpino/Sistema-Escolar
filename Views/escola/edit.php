<?php ob_start(); ?>

<div class="page-header">
    <h1>✏️ Editar Escola</h1>
    <a href="index.php?page=escola" class="btn btn-primary">← Voltar</a>
</div>

<div class="card">
    <form action="index.php?page=escola&action=update" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($escola['id']); ?>">
        
        <div class="form-row">
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?php echo htmlspecialchars($escola['nome']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="cnpj">CNPJ</label>
                <input type="text" id="cnpj" name="cnpj" class="form-control" value="<?php echo htmlspecialchars($escola['cnpj'] ?? ''); ?>" maxlength="18">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" class="form-control" value="<?php echo htmlspecialchars($escola['telefone'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($escola['email'] ?? ''); ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="endereco">Endereço</label>
            <input type="text" id="endereco" name="endereco" class="form-control" value="<?php echo htmlspecialchars($escola['endereco'] ?? ''); ?>">
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" class="form-control" value="<?php echo htmlspecialchars($escola['cidade'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="estado">Estado</label>
                <select id="estado" name="estado" class="form-control">
                    <option value="">Selecione...</option>
                    <?php
                    $estados = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
                    foreach ($estados as $uf) {
                        $selected = ($escola['estado'] == $uf) ? 'selected' : '';
                        echo "<option value='$uf' $selected>$uf</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="cep">CEP</label>
                <input type="text" id="cep" name="cep" class="form-control" value="<?php echo htmlspecialchars($escola['cep'] ?? ''); ?>" maxlength="10">
            </div>
        </div>
        
        <div class="form-group">
            <label for="local_id">Local</label>
            <select id="local_id" name="local_id" class="form-control">
                <option value="">Selecione...</option>
                <?php foreach ($locais as $local): ?>
                    <option value="<?php echo $local['id']; ?>" <?php echo ($escola['local_id'] == $local['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($local['nome']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="checkbox-group">
            <input type="checkbox" id="ativo" name="ativo" <?php echo $escola['ativo'] ? 'checked' : ''; ?>>
            <label for="ativo">Ativa</label>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Atualizar</button>
            <a href="index.php?page=escola" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
$pageTitle = 'Editar Escola - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
