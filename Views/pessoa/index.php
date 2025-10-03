<?php ob_start(); ?>

<div class="page-header">
    <h1>👥 Gerenciar Pessoas</h1>
    <a href="index.php?page=pessoa&action=create" class="btn btn-primary">+ Nova Pessoa</a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Tipo</th>
                    <th>Telefone</th>
                    <th>Escola</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pessoas)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Nenhuma pessoa cadastrada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pessoas as $pessoa): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($pessoa['id']); ?></td>
                            <td><?php echo htmlspecialchars($pessoa['nome']); ?></td>
                            <td><?php echo htmlspecialchars($pessoa['cpf']); ?></td>
                            <td>
                                <?php
                                $tipoBadge = [
                                    'aluno' => 'badge-info',
                                    'professor' => 'badge-success',
                                    'funcionario' => 'badge-warning',
                                    'responsavel' => 'badge-danger'
                                ];
                                $badgeClass = $tipoBadge[$pessoa['tipo']] ?? 'badge-info';
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($pessoa['tipo']); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($pessoa['telefone'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($pessoa['escola_nome'] ?? '-'); ?></td>
                            <td>
                                <?php if ($pessoa['ativo']): ?>
                                    <span class="badge badge-success">Ativo</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inativo</span>
                                <?php endif; ?>
                            </td>
                            <td class="table-actions">
                                <a href="index.php?page=pessoa&action=edit&id=<?php echo $pessoa['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="index.php?page=pessoa&action=delete&id=<?php echo $pessoa['id']; ?>" class="btn btn-danger btn-sm btn-delete">Excluir</a>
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
$pageTitle = 'Pessoas - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
