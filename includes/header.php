<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examlap - Générateur de sujets d'examen</title>
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">
                        <span class="logo-text">Examlap</span>
                    </a>
                </div>
                
                <nav class="main-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <ul class="nav-links">
                            <li><a href="index.php">Accueil</a></li>
                            <li><a href="create-exam.php">Créer un examen</a></li>
                            <li><a href="my-exams.php">Mes examens</a></li>
                            <li><a href="auto-generate.php">Génération auto</a></li>
                        </ul>
                    <?php endif; ?>
                </nav>
                
                <div class="user-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="user-menu">
                            <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            <a href="logout.php" class="btn btn-sm btn-outline">Déconnexion</a>
                        </div>
                    <?php else: ?>
                        <div class="auth-buttons">
                            <a href="login.php" class="btn btn-sm btn-outline">Connexion</a>
                            <a href="register.php" class="btn btn-sm btn-primary">Inscription</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    
    <main class="main-content">
