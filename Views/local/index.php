<?php ob_start(); ?>

<div class="page-header">
    <h1>📍 Gerenciar Locais</h1>
    <a href="index.php?page=local&action=create" class="btn btn-primary">+ Novo Local</a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Capacidade</th>
                    <th>Andar</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($locais)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Nenhum local cadastrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($locais as $local): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($local['id']); ?></td>
                            <td><?php echo htmlspecialchars($local['nome']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($local['tipo'])); ?></td>
                            <td><?php echo htmlspecialchars($local['capacidade']); ?></td>
                            <td><?php echo htmlspecialchars($local['andar'] ?? '-'); ?></td>
                            <td>
                                <?php if ($local['ativo']): ?>
                                    <span class="badge badge-success">Ativo</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inativo</span>
                                <?php endif; ?>
                            </td>
                            <td class="table-actions">
                                <a href="index.php?page=local&action=edit&id=<?php echo $local['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="index.php?page=local&action=delete&id=<?php echo $local['id']; ?>" class="btn btn-danger btn-sm btn-delete">Excluir</a>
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
$pageTitle = 'Locais - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
