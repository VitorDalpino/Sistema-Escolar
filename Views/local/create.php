<?php ob_start(); ?>

<div class="page-header">
    <h1>➕ Novo Local</h1>
    <a href="index.php?page=local" class="btn btn-primary">← Voltar</a>
</div>

<div class="card">
    <form action="index.php?page=local&action=store" method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="tipo">Tipo *</label>
                <select id="tipo" name="tipo" class="form-control" required>
                    <option value="sala">Sala</option>
                    <option value="predio">Prédio</option>
                    <option value="laboratorio">Laboratório</option>
                    <option value="biblioteca">Biblioteca</option>
                    <option value="quadra">Quadra</option>
                    <option value="outro">Outro</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="capacidade">Capacidade</label>
                <input type="number" id="capacidade" name="capacidade" class="form-control" value="0" min="0">
            </div>
            
            <div class="form-group">
                <label for="andar">Andar</label>
                <input type="text" id="andar" name="andar" class="form-control" placeholder="Ex: 1º, 2º, Térreo">
            </div>
        </div>
        
        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" class="form-control" rows="4"></textarea>
        </div>
        
        <div class="checkbox-group">
            <input type="checkbox" id="ativo" name="ativo" checked>
            <label for="ativo">Ativo</label>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="index.php?page=local" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
$pageTitle = 'Novo Local - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
