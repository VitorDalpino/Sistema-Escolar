<?php ob_start(); ?>

<div class="page-header">
    <h1>🏠 Dashboard</h1>
</div>

<div class="dashboard-grid">
    <div class="stat-card">
        <h3>📍 Total de Locais</h3>
        <div class="value"><?php echo $stats['total_locais']; ?></div>
    </div>
    
    <div class="stat-card success">
        <h3>🏫 Total de Escolas</h3>
        <div class="value"><?php echo $stats['total_escolas']; ?></div>
    </div>
    
    <div class="stat-card warning">
        <h3>👥 Total de Pessoas</h3>
        <div class="value"><?php echo $stats['total_pessoas']; ?></div>
    </div>
    
    <div class="stat-card <?php echo $stats['saldo'] >= 0 ? 'success' : 'danger'; ?>">
        <h3>💰 Saldo Financeiro</h3>
        <div class="value">R$ <?php echo number_format($stats['saldo'], 2, ',', '.'); ?></div>
    </div>
</div>

<div class="card">
    <h2>👥 Distribuição de Pessoas</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
        <div style="padding: 15px; background: #d1ecf1; border-radius: 5px; text-align: center;">
            <div style="font-size: 1.5rem; font-weight: bold; color: #0c5460;"><?php echo $stats['alunos']; ?></div>
            <div style="color: #0c5460;">Alunos</div>
        </div>
        
        <div style="padding: 15px; background: #d4edda; border-radius: 5px; text-align: center;">
            <div style="font-size: 1.5rem; font-weight: bold; color: #155724;"><?php echo $stats['professores']; ?></div>
            <div style="color: #155724;">Professores</div>
        </div>
        
        <div style="padding: 15px; background: #fff3cd; border-radius: 5px; text-align: center;">
            <div style="font-size: 1.5rem; font-weight: bold; color: #856404;"><?php echo $stats['funcionarios']; ?></div>
            <div style="color: #856404;">Funcionários</div>
        </div>
        
        <div style="padding: 15px; background: #f8d7da; border-radius: 5px; text-align: center;">
            <div style="font-size: 1.5rem; font-weight: bold; color: #721c24;"><?php echo $stats['responsaveis']; ?></div>
            <div style="color: #721c24;">Responsáveis</div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
    <div class="card" style="background: linear-gradient(135deg, #27ae60 0%, #229954 100%); color: white;">
        <h3>💵 Total de Receitas</h3>
        <div style="font-size: 2rem; font-weight: bold; margin-top: 10px;">
            R$ <?php echo number_format($stats['receitas'], 2, ',', '.'); ?>
        </div>
        <p style="margin-top: 10px; opacity: 0.9;">Valores pagos</p>
    </div>
    
    <div class="card" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: white;">
        <h3>💸 Total de Despesas</h3>
        <div style="font-size: 2rem; font-weight: bold; margin-top: 10px;">
            R$ <?php echo number_format($stats['despesas'], 2, ',', '.'); ?>
        </div>
        <p style="margin-top: 10px; opacity: 0.9;">Valores pagos</p>
    </div>
</div>

<?php if (!empty($stats['pendentes'])): ?>
<div class="card" style="margin-top: 20px;">
    <h2>⚠️ Transações Pendentes</h2>
    <div class="table-container" style="margin-top: 15px;">
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Descrição</th>
                    <th>Tipo</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($stats['pendentes'], 0, 5) as $pendente): ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($pendente['data_transacao'])); ?></td>
                        <td><?php echo htmlspecialchars($pendente['descricao']); ?></td>
                        <td>
                            <?php if ($pendente['tipo'] == 'receita'): ?>
                                <span class="badge badge-success">Receita</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Despesa</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight: bold;">R$ <?php echo number_format($pendente['valor'], 2, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (count($stats['pendentes']) > 5): ?>
        <p style="margin-top: 10px; text-align: center;">
            <a href="index.php?page=financeiro" class="btn btn-primary btn-sm">Ver todas (<?php echo count($stats['pendentes']); ?>)</a>
        </p>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php 
$content = ob_get_clean();
$pageTitle = 'Dashboard - ' . SITE_NAME;
require_once __DIR__ . '/layout/template.php';
?>
