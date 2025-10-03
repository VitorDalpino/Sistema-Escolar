<?php ob_start(); ?>

<div class="page-header">
    <h1>✏️ Editar Transação</h1>
    <a href="index.php?page=financeiro" class="btn btn-primary">← Voltar</a>
</div>

<div class="card">
    <form action="index.php?page=financeiro&action=update" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($transacao['id']); ?>">
        
        <div class="form-row">
            <div class="form-group">
                <label for="descricao">Descrição *</label>
                <input type="text" id="descricao" name="descricao" class="form-control" value="<?php echo htmlspecialchars($transacao['descricao']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="tipo">Tipo *</label>
                <select id="tipo" name="tipo" class="form-control" required>
                    <option value="receita" <?php echo $transacao['tipo'] == 'receita' ? 'selected' : ''; ?>>Receita</option>
                    <option value="despesa" <?php echo $transacao['tipo'] == 'despesa' ? 'selected' : ''; ?>>Despesa</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="categoria">Categoria</label>
                <input type="text" id="categoria" name="categoria" class="form-control" value="<?php echo htmlspecialchars($transacao['categoria'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="valor">Valor *</label>
                <input type="number" id="valor" name="valor" class="form-control" step="0.01" min="0" value="<?php echo htmlspecialchars($transacao['valor']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="data_transacao">Data *</label>
                <input type="date" id="data_transacao" name="data_transacao" class="form-control" value="<?php echo htmlspecialchars($transacao['data_transacao']); ?>" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="pessoa_id">Pessoa</label>
                <select id="pessoa_id" name="pessoa_id" class="form-control">
                    <option value="">Selecione...</option>
                    <?php foreach ($pessoas as $pessoa): ?>
                        <option value="<?php echo $pessoa['id']; ?>" <?php echo ($transacao['pessoa_id'] == $pessoa['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($pessoa['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="escola_id">Escola</label>
                <select id="escola_id" name="escola_id" class="form-control">
                    <option value="">Selecione...</option>
                    <?php foreach ($escolas as $escola): ?>
                        <option value="<?php echo $escola['id']; ?>" <?php echo ($transacao['escola_id'] == $escola['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($escola['nome']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="forma_pagamento">Forma de Pagamento *</label>
                <select id="forma_pagamento" name="forma_pagamento" class="form-control" required>
                    <option value="dinheiro" <?php echo $transacao['forma_pagamento'] == 'dinheiro' ? 'selected' : ''; ?>>Dinheiro</option>
                    <option value="cartao_credito" <?php echo $transacao['forma_pagamento'] == 'cartao_credito' ? 'selected' : ''; ?>>Cartão de Crédito</option>
                    <option value="cartao_debito" <?php echo $transacao['forma_pagamento'] == 'cartao_debito' ? 'selected' : ''; ?>>Cartão de Débito</option>
                    <option value="pix" <?php echo $transacao['forma_pagamento'] == 'pix' ? 'selected' : ''; ?>>PIX</option>
                    <option value="transferencia" <?php echo $transacao['forma_pagamento'] == 'transferencia' ? 'selected' : ''; ?>>Transferência</option>
                    <option value="boleto" <?php echo $transacao['forma_pagamento'] == 'boleto' ? 'selected' : ''; ?>>Boleto</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="status">Status *</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="pendente" <?php echo $transacao['status'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                    <option value="pago" <?php echo $transacao['status'] == 'pago' ? 'selected' : ''; ?>>Pago</option>
                    <option value="cancelado" <?php echo $transacao['status'] == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="observacao">Observação</label>
            <textarea id="observacao" name="observacao" class="form-control" rows="3"><?php echo htmlspecialchars($transacao['observacao'] ?? ''); ?></textarea>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Atualizar</button>
            <a href="index.php?page=financeiro" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
$pageTitle = 'Editar Transação - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
