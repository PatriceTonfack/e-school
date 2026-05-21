<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Vérification de l'ID de l'examen
if (!isset($_GET['exam_id']) || !is_numeric($_GET['exam_id'])) {
    header('Location: my-exams.php');
    exit;
}

$exam_id = (int)$_GET['exam_id'];

// Vérification que l'examen appartient à l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ? AND user_id = ?");
$stmt->execute([$exam_id, $_SESSION['user_id']]);
$exam = $stmt->fetch();

if (!$exam) {
    header('Location: my-exams.php');
    exit;
}

// Récupération des questions
$stmt = $pdo->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY question_order ASC");
$stmt->execute([$exam_id]);
$questions = $stmt->fetchAll();

// Récupération des options et réponses pour chaque question
foreach ($questions as &$question) {
    if ($question['question_type'] === 'qcm' || $question['question_type'] === 'true_false') {
        $stmt = $pdo->prepare("SELECT * FROM question_options WHERE question_id = ?");
        $stmt->execute([$question['id']]);
        $question['options'] = $stmt->fetchAll();
    } else if ($question['question_type'] === 'essay') {
        $stmt = $pdo->prepare("SELECT * FROM question_answers WHERE question_id = ?");
        $stmt->execute([$question['id']]);
        $question['answer'] = $stmt->fetch();
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>Aperçu de l'examen</h1>
        <div class="exam-meta">
            <h2><?php echo htmlspecialchars($exam['title']); ?></h2>
            <?php if (!empty($exam['subject'])): ?>
                <p><strong>Matière:</strong> <?php echo htmlspecialchars($exam['subject']); ?></p>
            <?php endif; ?>
            <?php if (!empty($exam['duration'])): ?>
                <p><strong>Durée:</strong> <?php echo $exam['duration']; ?> minutes</p>
            <?php endif; ?>
            <?php if (!empty($exam['description'])): ?>
                <p><strong>Description:</strong> <?php echo htmlspecialchars($exam['description']); ?></p>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="preview-actions">
        <a href="add-questions.php?exam_id=<?php echo $exam_id; ?>" class="btn btn-secondary">Retour à l'édition</a>
        <a href="print-exam.php?exam_id=<?php echo $exam_id; ?>&type=exam" class="btn btn-primary" target="_blank">Imprimer le sujet</a>
        <a href="print-exam.php?exam_id=<?php echo $exam_id; ?>&type=correction" class="btn btn-success" target="_blank">Imprimer la correction</a>
    </div>
    
    <div class="exam-preview">
        <h2>Questions (<?php echo count($questions); ?>)</h2>
        
        <?php if (count($questions) > 0): ?>
            <div class="questions-preview">
                <?php foreach ($questions as $index => $question): ?>
                    <div class="question-preview-item">
                        <div class="question-header">
                            <span class="question-number"><?php echo $index + 1; ?></span>
                            <span class="question-type">
                                <?php 
                                    switch($question['question_type']) {
                                        case 'qcm': echo 'QCM'; break;
                                        case 'true_false': echo 'Vrai/Faux'; break;
                                        case 'essay': echo 'Rédaction'; break;
                                    }
                                ?>
                            </span>
                            <span class="question-points"><?php echo $question['points']; ?> pts</span>
                        </div>
                        <div class="question-content">
                            <p><?php echo htmlspecialchars($question['question_text']); ?></p>
                            
                            <?php if ($question['question_type'] === 'qcm' || $question['question_type'] === 'true_false'): ?>
                                <div class="options-preview">
                                    <?php foreach ($question['options'] as $option): ?>
                                        <div class="option-preview <?php echo $option['is_correct'] ? 'correct-option' : ''; ?>">
                                            <span class="option-marker"><?php echo $option['is_correct'] ? '✓' : '○'; ?></span>
                                            <span class="option-text"><?php echo htmlspecialchars($option['option_text']); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php elseif ($question['question_type'] === 'essay' && isset($question['answer'])): ?>
                                <div class="essay-answer-preview">
                                    <h4>Réponse attendue:</h4>
                                    <div class="answer-text"><?php echo nl2br(htmlspecialchars($question['answer']['answer_text'])); ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-questions">
                <p>Aucune question n'a été ajoutée à cet examen.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
