<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'EdiCommer - Gestor de Productos'; ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-title">
                <span class="header-logo"><i class="fas fa-shopping-cart"></i></span>
                <div>
                    <h1>EdiCommer</h1>
                    <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">
                        Sistema de Gestión de Productos
                    </p>
                </div>
            </div>

            <!-- Navigation -->
            <nav>
                <ul class="nav-menu">
                    <li>
                        <a href="index.php?controller=producto&action=index"
                           class="<?php echo ($controller ?? 'producto') === 'producto' ? 'active' : ''; ?>">
                            <i class="fas fa-box"></i> Productos
                        </a>
                    </li>
                    <li>
                        <a href="index.php?controller=categoria&action=index"
                           class="<?php echo ($controller ?? '') === 'categoria' ? 'active' : ''; ?>">
                            <i class="fas fa-folder"></i> Categorías
                        </a>
                    </li>
                </ul>
            </nav>
        </header>

        <!-- Alerts -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success fade-in">
                <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
                <span><?php echo $_SESSION['success']; ?></span>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error fade-in">
                <i class="fas fa-exclamation-circle" style="font-size: 1.5rem;"></i>
                <span><?php echo $_SESSION['error']; ?></span>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
