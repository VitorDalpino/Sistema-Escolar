<?php ob_start(); ?>

<div class="page-header">
    <h1>💰 Gerenciar Financeiro</h1>
    <a href="index.php?page=financeiro&action=create" class="btn btn-primary">+ Nova Transação</a>
</div>

<div class="card" style="background: linear-gradient(135deg, <?php echo $saldo >= 0 ? '#27ae60' : '#e74c3c'; ?> 0%, <?php echo $saldo >= 0 ? '#229954' : '#c0392b'; ?> 100%); color: white; margin-bottom: 20px;">
    <h3>💵 Saldo Total</h3>
    <div style="font-size: 2.5rem; font-weight: bold;">
        R$ <?php echo number_format($saldo, 2, ',', '.'); ?>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Descrição</th>
                    <th>Tipo</th>
                    <th>Categoria</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>Pessoa</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transacoes)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">Nenhuma transação cadastrada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transacoes as $transacao): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($transacao['id']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($transacao['data_transacao'])); ?></td>
                            <td><?php echo htmlspecialchars($transacao['descricao']); ?></td>
                            <td>
                                <?php if ($transacao['tipo'] == 'receita'): ?>
                                    <span class="badge badge-success">Receita</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Despesa</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($transacao['categoria'] ?? '-'); ?></td>
                            <td style="font-weight: bold; color: <?php echo $transacao['tipo'] == 'receita' ? '#27ae60' : '#e74c3c'; ?>;">
                                R$ <?php echo number_format($transacao['valor'], 2, ',', '.'); ?>
                            </td>
                            <td>
                                <?php
                                $statusBadge = [
                                    'pago' => 'badge-success',
                                    'pendente' => 'badge-warning',
                                    'cancelado' => 'badge-danger'
                                ];
                                $badgeClass = $statusBadge[$transacao['status']] ?? 'badge-info';
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($transacao['status']); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($transacao['pessoa_nome'] ?? '-'); ?></td>
                            <td class="table-actions">
                                <a href="index.php?page=financeiro&action=edit&id=<?php echo $transacao['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="index.php?page=financeiro&action=delete&id=<?php echo $transacao['id']; ?>" class="btn btn-danger btn-sm btn-delete">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
$content = ob_get_clean();
$pageTitle = 'Financeiro - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
