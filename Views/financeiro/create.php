<?php ob_start(); ?>

<div class="page-header">
    <h1>➕ Nova Transação</h1>
    <a href="index.php?page=financeiro" class="btn btn-primary">← Voltar</a>
</div>

<div class="card">
    <form action="index.php?page=financeiro&action=store" method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="descricao">Descrição *</label>
                <input type="text" id="descricao" name="descricao" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="tipo">Tipo *</label>
                <select id="tipo" name="tipo" class="form-control" required>
                    <option value="receita">Receita</option>
                    <option value="despesa">Despesa</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="categoria">Categoria</label>
                <input type="text" id="categoria" name="categoria" class="form-control" placeholder="Ex: mensalidade, salário, material">
            </div>
            
            <div class="form-group">
                <label for="valor">Valor *</label>
                <input type="number" id="valor" name="valor" class="form-control" step="0.01" min="0" required>
            </div>
            
            <div class="form-group">
                <label for="data_transacao">Data *</label>
                <input type="date" id="data_transacao" name="data_transacao" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="pessoa_id">Pessoa</label>
                <select id="pessoa_id" name="pessoa_id" class="form-control">
                    <option value="">Selecione...</option>
                    <?php foreach ($pessoas as $pessoa): ?>
                        <option value="<?php echo $pessoa['id']; ?>"><?php echo htmlspecialchars($pessoa['nome']); ?></option>
                    <?php endforeach; ?>
                </select>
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
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="forma_pagamento">Forma de Pagamento *</label>
                <select id="forma_pagamento" name="forma_pagamento" class="form-control" required>
                    <option value="dinheiro">Dinheiro</option>
                    <option value="cartao_credito">Cartão de Crédito</option>
                    <option value="cartao_debito">Cartão de Débito</option>
                    <option value="pix">PIX</option>
                    <option value="transferencia">Transferência</option>
                    <option value="boleto">Boleto</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="status">Status *</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="pendente">Pendente</option>
                    <option value="pago">Pago</option>
                    <option value="cancelado">Cancelado</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="observacao">Observação</label>
            <textarea id="observacao" name="observacao" class="form-control" rows="3"></textarea>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="index.php?page=financeiro" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
$pageTitle = 'Nova Transação - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
