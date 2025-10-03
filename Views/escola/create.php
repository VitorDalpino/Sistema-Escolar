<?php ob_start(); ?>

<div class="page-header">
    <h1>➕ Nova Escola</h1>
    <a href="index.php?page=escola" class="btn btn-primary">← Voltar</a>
</div>

<div class="card">
    <form action="index.php?page=escola&action=store" method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="cnpj">CNPJ</label>
                <input type="text" id="cnpj" name="cnpj" class="form-control" maxlength="18">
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
        
        <div class="form-row">
            <div class="form-group">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="estado">Estado</label>
                <select id="estado" name="estado" class="form-control">
                    <option value="">Selecione...</option>
                    <option value="AC">AC</option>
                    <option value="AL">AL</option>
                    <option value="AP">AP</option>
                    <option value="AM">AM</option>
                    <option value="BA">BA</option>
                    <option value="CE">CE</option>
                    <option value="DF">DF</option>
                    <option value="ES">ES</option>
                    <option value="GO">GO</option>
                    <option value="MA">MA</option>
                    <option value="MT">MT</option>
                    <option value="MS">MS</option>
                    <option value="MG">MG</option>
                    <option value="PA">PA</option>
                    <option value="PB">PB</option>
                    <option value="PR">PR</option>
                    <option value="PE">PE</option>
                    <option value="PI">PI</option>
                    <option value="RJ">RJ</option>
                    <option value="RN">RN</option>
                    <option value="RS">RS</option>
                    <option value="RO">RO</option>
                    <option value="RR">RR</option>
                    <option value="SC">SC</option>
                    <option value="SP">SP</option>
                    <option value="SE">SE</option>
                    <option value="TO">TO</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="cep">CEP</label>
                <input type="text" id="cep" name="cep" class="form-control" maxlength="10">
            </div>
        </div>
        
        <div class="form-group">
            <label for="local_id">Local</label>
            <select id="local_id" name="local_id" class="form-control">
                <option value="">Selecione...</option>
                <?php foreach ($locais as $local): ?>
                    <option value="<?php echo $local['id']; ?>"><?php echo htmlspecialchars($local['nome']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="checkbox-group">
            <input type="checkbox" id="ativo" name="ativo" checked>
            <label for="ativo">Ativa</label>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="index.php?page=escola" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
$pageTitle = 'Nova Escola - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
