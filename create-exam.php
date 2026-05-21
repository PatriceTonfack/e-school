<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$success = '';
$error = '';

// Traitement de la création d'examen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_exam'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $subject = trim($_POST['subject']);
    $duration = (int)$_POST['duration'];
    
    if (empty($title)) {
        $error = 'Le titre de l\'examen est requis';
    } else {
        // Création de l'examen
        $stmt = $pdo->prepare("INSERT INTO exams (user_id, title, description, subject, duration, created_at) 
                              VALUES (?, ?, ?, ?, ?, NOW())");
        
        if ($stmt->execute([$_SESSION['user_id'], $title, $description, $subject, $duration])) {
            $exam_id = $pdo->lastInsertId();
            
            // Redirection vers la page d'ajout de questions
            header("Location: add-questions.php?exam_id=$exam_id");
            exit;
        } else {
            $error = 'Une erreur est survenue lors de la création de l\'examen';
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>Créer un nouvel examen</h1>
        <p>Définissez les informations générales de votre examen</p>
    </div>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="exam-form">
        <form method="POST" action="create-exam.php">
            <div class="form-group">
                <label for="title">Titre de l'examen *</label>
                <input type="text" id="title" name="title" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label for="subject">Matière</label>
                <input type="text" id="subject" name="subject" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="duration">Durée (minutes)</label>
                <input type="number" id="duration" name="duration" class="form-control" min="1" value="60">
            </div>
            
            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">Annuler</a>
                <button type="submit" name="save_exam" class="btn btn-primary">Continuer vers les questions</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
