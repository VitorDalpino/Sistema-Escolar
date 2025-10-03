<?php ob_start(); ?>

<div class="page-header">
    <h1>🏫 Gerenciar Escolas</h1>
    <a href="index.php?page=escola&action=create" class="btn btn-primary">+ Nova Escola</a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>CNPJ</th>
                    <th>Cidade/UF</th>
                    <th>Telefone</th>
                    <th>Local</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($escolas)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Nenhuma escola cadastrada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($escolas as $escola): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($escola['id']); ?></td>
                            <td><?php echo htmlspecialchars($escola['nome']); ?></td>
                            <td><?php echo htmlspecialchars($escola['cnpj'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($escola['cidade'] . '/' . $escola['estado']); ?></td>
                            <td><?php echo htmlspecialchars($escola['telefone'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($escola['local_nome'] ?? '-'); ?></td>
                            <td>
                                <?php if ($escola['ativo']): ?>
                                    <span class="badge badge-success">Ativa</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inativa</span>
                                <?php endif; ?>
                            </td>
                            <td class="table-actions">
                                <a href="index.php?page=escola&action=edit&id=<?php echo $escola['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="index.php?page=escola&action=delete&id=<?php echo $escola['id']; ?>" class="btn btn-danger btn-sm btn-delete">Excluir</a>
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
$pageTitle = 'Escolas - ' . SITE_NAME;
require_once __DIR__ . '/../layout/template.php';
?>
