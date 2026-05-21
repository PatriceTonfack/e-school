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
$generated_exam = null;

// Traitement de la génération automatique
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_exam'])) {
    $title = trim($_POST['title']);
    $subject = trim($_POST['subject']);
    $duration = (int)$_POST['duration'];
    $content = trim($_POST['content']);
    $num_questions = (int)$_POST['num_questions'];
    
    if (empty($title) || empty($content)) {
        $error = 'Le titre et le contenu sont requis';
    } elseif ($num_questions < 1 || $num_questions > 20) {
        $error = 'Le nombre de questions doit être compris entre 1 et 20';
    } else {
        // Création de l'examen
        $stmt = $pdo->prepare("INSERT INTO exams (user_id, title, subject, duration, created_at) 
                              VALUES (?, ?, ?, ?, NOW())");
        
        if ($stmt->execute([$_SESSION['user_id'], $title, $subject, $duration])) {
            $exam_id = $pdo->lastInsertId();
            
            // Génération des questions
            $generated_questions = generateQuestionsFromContent($content, $num_questions);
            
            // Ajout des questions générées à l'examen
            $question_order = 1;
            foreach ($generated_questions as $gen_question) {
                // Ajout de la question
                $stmt = $pdo->prepare("INSERT INTO questions (exam_id, question_text, question_type, points, question_order) 
                                      VALUES (?, ?, ?, ?, ?)");
                
                $stmt->execute([
                    $exam_id, 
                    $gen_question['question'], 
                    $gen_question['type'], 
                    $gen_question['points'], 
                    $question_order
                ]);
                
                $question_id = $pdo->lastInsertId();
                $question_order++;
                
                // Ajout des options ou réponses
                if ($gen_question['type'] === 'qcm' || $gen_question['type'] === 'true_false') {
                    foreach ($gen_question['options'] as $option) {
                        $stmt = $pdo->prepare("INSERT INTO question_options (question_id, option_text, is_correct) 
                                              VALUES (?, ?, ?)");
                        $stmt->execute([
                            $question_id, 
                            $option['text'], 
                            $option['is_correct'] ? 1 : 0
                        ]);
                    }
                } elseif ($gen_question['type'] === 'essay') {
                    $stmt = $pdo->prepare("INSERT INTO question_answers (question_id, answer_text) VALUES (?, ?)");
                    $stmt->execute([$question_id, $gen_question['answer']]);
                }
            }
            
            $success = 'Examen généré avec succès';
            
            // Redirection vers la page d'aperçu de l'examen
            header("Location: preview-exam.php?exam_id=$exam_id");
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
        <h1>Génération automatique d'examen</h1>
        <p>Entrez un texte ou un contenu pédagogique pour générer automatiquement un examen</p>
    </div>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="auto-generate-form">
        <form method="POST" action="auto-generate.php">
            <div class="form-group">
                <label for="title">Titre de l'examen *</label>
                <input type="text" id="title" name="title" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="subject">Matière</label>
                <input type="text" id="subject" name="subject" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="duration">Durée (minutes)</label>
                <input type="number" id="duration" name="duration" class="form-control" min="1" value="60">
            </div>
            
            <div class="form-group">
                <label for="num_questions">Nombre de questions à générer</label>
                <input type="number" id="num_questions" name="num_questions" class="form-control" min="1" max="20" value="5">
                <small class="form-text text-muted">Maximum 20 questions</small>
            </div>
            
            <div class="form-group">
                <label for="content">Contenu pédagogique *</label>
                <textarea id="content" name="content" class="form-control" rows="10" required></textarea>
                <small class="form-text text-muted">Entrez un texte, un cours ou un contenu pédagogique à partir duquel générer des questions</small>
            </div>
            
            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">Annuler</a>
                <button type="submit" name="generate_exam" class="btn btn-primary">Générer l'examen</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
