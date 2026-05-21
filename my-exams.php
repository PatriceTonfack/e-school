<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Récupération des examens de l'utilisateur
$stmt = $pdo->prepare("SELECT e.*, 
                      (SELECT COUNT(*) FROM questions WHERE exam_id = e.id) as question_count 
                      FROM exams e 
                      WHERE e.user_id = ? 
                      ORDER BY e.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$exams = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>Mes examens</h1>
        <a href="create-exam.php" class="btn btn-primary">Créer un nouvel examen</a>
    </div>
    
    <?php if (count($exams) > 0): ?>
        <div class="exams-list">
            <?php foreach ($exams as $exam): ?>
                <div class="exam-card">
                    <div class="exam-info">
                        <h2><?php echo htmlspecialchars($exam['title']); ?></h2>
                        <?php if (!empty($exam['subject'])): ?>
                            <p class="exam-subject"><?php echo htmlspecialchars($exam['subject']); ?></p>
                        <?php endif; ?>
                        <p class="exam-meta">
                            <span class="exam-date">Créé le <?php echo date('d/m/Y', strtotime($exam['created_at'])); ?></span>
                            <span class="exam-questions"><?php echo $exam['question_count']; ?> question(s)</span>
                            <?php if (!empty($exam['duration'])): ?>
                                <span class="exam-duration"><?php echo $exam['duration']; ?> minutes</span>
                            <?php endif; ?>
                        </p>
                        <?php if (!empty($exam['description'])): ?>
                            <p class="exam-description"><?php echo htmlspecialchars(substr($exam['description'], 0, 100)); ?><?php echo strlen($exam['description']) > 100 ? '...' : ''; ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="exam-actions">
                        <a href="preview-exam.php?exam_id=<?php echo $exam['id']; ?>" class="btn btn-secondary">Aperçu</a>
                        <a href="add-questions.php?exam_id=<?php echo $exam['id']; ?>" class="btn btn-primary">Modifier</a>
                        <a href="delete-exam.php?exam_id=<?php echo $exam['id']; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet examen ?')">Supprimer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-exams">
            <p>Vous n'avez pas encore créé d'examen.</p>
            <a href="create-exam.php" class="btn btn-primary">Créer votre premier examen</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
