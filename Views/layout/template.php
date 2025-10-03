<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>📚 Sistema Escolar</h2>
            <button class="toggle-btn" id="toggleBtn">☰</button>
        </div>
        
        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item <?php echo (!isset($_GET['page']) ? 'active' : ''); ?>">
                <span class="icon">🏠</span>
                <span class="text">Dashboard</span>
            </a>
            
            <a href="index.php?page=local" class="nav-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'local' ? 'active' : ''); ?>">
                <span class="icon">📍</span>
                <span class="text">Locais</span>
            </a>
            
            <a href="index.php?page=escola" class="nav-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'escola' ? 'active' : ''); ?>">
                <span class="icon">🏫</span>
                <span class="text">Escolas</span>
            </a>
            
            <a href="index.php?page=pessoa" class="nav-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'pessoa' ? 'active' : ''); ?>">
                <span class="icon">👥</span>
                <span class="text">Pessoas</span>
            </a>
            
            <a href="index.php?page=financeiro" class="nav-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'financeiro' ? 'active' : ''); ?>">
                <span class="icon">💰</span>
                <span class="text">Financeiro</span>
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <p>&copy; 2025 Sistema Escolar</p>
        </div>
    </aside>
    
    <main class="main-content" id="mainContent">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php 
                    echo $_SESSION['success']; 
                    unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php 
                    echo $_SESSION['error']; 
                    unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php echo $content ?? ''; ?>
    </main>
    
    <script src="assets/js/script.js"></script>
</body>
</html>
