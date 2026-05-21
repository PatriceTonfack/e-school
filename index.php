<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirection vers la page de connexion si l'utilisateur n'est pas connecté
if (!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header('Location: login.php');
    exit;
}

// Page d'accueil
include 'includes/header.php';
?>

<div class="container">
    <div class="welcome-section">
        <h1>Bienvenue sur Examlap</h1>
        <p>Votre générateur automatique de sujets d'examen</p>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="dashboard-actions">
                <a href="create-exam.php" class="btn btn-primary">Créer un nouvel examen</a>
                <a href="my-exams.php" class="btn btn-secondary">Mes examens</a>
                <a href="auto-generate.php" class="btn btn-special">Génération automatique</a>
            </div>
        <?php else: ?>
            <div class="login-prompt">
                <p>Connectez-vous pour commencer à créer des examens</p>
                <a href="login.php" class="btn btn-primary">Se connecter</a>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="features-section">
        <h2>Fonctionnalités principales</h2>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-file-alt" style="height: 50px;width:50px; color: blue"></i>
                <h3>Création d'examens</h3>
                <p>Créez des QCM, des questions vrai/faux et des questions de rédaction</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-check-circle" style="height: 50px;width:50px; color: blue"></i>
                <h3>Correction intégrée</h3>
                <p>Ajoutez les réponses pendant la création du sujet</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-print" style="height: 50px;width:50px; color: blue"></i>
                <h3>Impression facile</h3>
                <p>Imprimez les sujets et leurs corrections</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-magic" style="height: 50px;width:50px; color: blue"></i>
                <h3>Génération automatique</h3>
                <p>Générez des examens à partir de textes ou documents</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
