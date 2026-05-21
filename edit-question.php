<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Vérification de l'ID de la question
if (!isset($_GET['question_id']) || !is_numeric($_GET['question_id'])) {
    header('Location: my-exams.php');
    exit;
}

$question_id = (int)$_GET['question_id'];

// Récupération de la question et vérification qu'elle appartient à un examen de l'utilisateur
$stmt = $pdo->prepare("SELECT q.*, e.id as exam_id, e.title as exam_title 
                      FROM questions q 
                      JOIN exams e ON q.exam_id = e.id 
                      WHERE q.id = ? AND e.user_id = ?");
$stmt->execute([$question_id, $_SESSION['user_id']]);
$question = $stmt->fetch();

if (!$question) {
    header('Location: my-exams.php');
    exit;
}

$exam_id = $question['exam_id'];

// Récupération des options ou réponses
if ($question['question_type'] === 'qcm' || $question['question_type'] === 'true_false') {
    $stmt = $pdo->prepare("SELECT * FROM question_options WHERE question_id = ?");
    $stmt->execute([$question_id]);
    $options = $stmt->fetchAll();
} elseif ($question['question_type'] === 'essay') {
    $stmt = $pdo->prepare("SELECT * FROM question_answers WHERE question_id = ?");
    $stmt->execute([$question_id]);
    $answer = $stmt->fetch();
}

$success = '';
$error = '';

// Traitement de la mise à jour de la question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_question'])) {
    $question_text = trim($_POST['question_text']);
    $points = (int)$_POST['points'];
    
    if (empty($question_text)) {
        $error = 'Le texte de la question est requis';
    } else {
        // Mise à jour de la question
        $stmt = $pdo->prepare("UPDATE questions SET question_text = ?, points = ? WHERE id = ?");
        
        if ($stmt->execute([$question_text, $points, $question_id])) {
            // Traitement des options pour QCM et Vrai/Faux
            if ($question['question_type'] === 'qcm' || $question['question_type'] === 'true_false') {
                // Suppression des options existantes
                $stmt = $pdo->prepare("DELETE FROM question_options WHERE question_id = ?");
                $stmt->execute([$question_id]);
                
                // Ajout des nouvelles options
                $options = $_POST['options'] ?? [];
                $correct_options = $_POST['correct_options'] ?? [];
                
                foreach ($options as $key => $option_text) {
                    if (!empty(trim($option_text))) {
                        $is_correct = in_array($key, $correct_options) ? 1 : 0;
                        
                        $stmt = $pdo->prepare("INSERT INTO question_options (question_id, option_text, is_correct) 
                                              VALUES (?, ?, ?)");
                        $stmt->execute([$question_id, trim($option_text), $is_correct]);
                    }
                }
            }
            
            // Traitement de la réponse pour les questions de rédaction
            if ($question['question_type'] === 'essay') {
                $answer_text = trim($_POST['answer_text'] ?? '');
                
                // Vérification si une réponse existe déjà
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM question_answers WHERE question_id = ?");
                $stmt->execute([$question_id]);
                $answer_exists = $stmt->fetchColumn() > 0;
                
                if ($answer_exists) {
                    $stmt = $pdo->prepare("UPDATE question_answers SET answer_text = ? WHERE question_id = ?");
                    $stmt->execute([$answer_text, $question_id]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO question_answers (question_id, answer_text) VALUES (?, ?)");
                    $stmt->execute([$question_id, $answer_text]);
                }
            }
            
            $success = 'Question mise à jour avec succès';
            
            // Rafraîchir les données
            $stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
            $stmt->execute([$question_id]);
            $question = $stmt->fetch();
            
            if ($question['question_type'] === 'qcm' || $question['question_type'] === 'true_false') {
                $stmt = $pdo->prepare("SELECT * FROM question_options WHERE question_id = ?");
                $stmt->execute([$question_id]);
                $options = $stmt->fetchAll();
            } elseif ($question['question_type'] === 'essay') {
                $stmt = $pdo->prepare("SELECT * FROM question_answers WHERE question_id = ?");
                $stmt->execute([$question_id]);
                $answer = $stmt->fetch();
            }
        } else {
            $error = 'Une erreur est survenue lors de la mise à jour de la question';
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>Modifier la question</h1>
        <p>Examen: <?php echo htmlspecialchars($question['exam_title']); ?></p>
    </div>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="edit-question-form">
        <form method="POST" action="edit-question.php?question_id=<?php echo $question_id; ?>">
            <div class="form-group">
                <label for="question_text">Texte de la question *</label>
                <textarea id="question_text" name="question_text" class="form-control" rows="3" required><?php echo htmlspecialchars($question['question_text']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="question_type">Type de question</label>
                <input type="text" class="form-control" value="<?php 
                    switch($question['question_type']) {
                        case 'qcm': echo 'QCM (Choix multiple)'; break;
                        case 'true_false': echo 'Vrai/Faux'; break;
                        case 'essay': echo 'Question de rédaction'; break;
                    }
                ?>" readonly>
            </div>
            
            <div class="form-group">
                <label for="points">Points</label>
                <input type="number" id="points" name="points" class="form-control" min="1" value="<?php echo $question['points']; ?>">
            </div>
            
            <?php if ($question['question_type'] === 'qcm'): ?>
                <!-- Options pour QCM -->
                <div class="question-options">
                    <h3>Options de réponse</h3>
                    <p>Cochez les réponses correctes</p>
                    
                    <div class="options-container">
                        <?php foreach ($options as $key => $option): ?>
                            <div class="option-item">
                                <div class="form-check">
                                    <input type="checkbox" name="correct_options[]" value="<?php echo $key; ?>" class="form-check-input" <?php echo $option['is_correct'] ? 'checked' : ''; ?>>
                                    <input type="text" name="options[]" class="form-control" value="<?php echo htmlspecialchars($option['option_text']); ?>">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" id="add_option" class="btn btn-sm btn-secondary">Ajouter une option</button>
                </div>
            <?php elseif ($question['question_type'] === 'true_false'): ?>
                <!-- Options pour Vrai/Faux -->
                <div class="question-options">
                    <h3>Options de réponse</h3>
                    <p>Sélectionnez la réponse correcte</p>
                    
                    <div class="options-container">
                        <?php foreach ($options as $key => $option): ?>
                            <div class="option-item">
                                <div class="form-check">
                                    <input type="radio" name="correct_options[]" value="<?php echo $key; ?>" class="form-check-input" <?php echo $option['is_correct'] ? 'checked' : ''; ?>>
                                    <input type="text" name="options[]" class="form-control" value="<?php echo htmlspecialchars($option['option_text']); ?>" readonly>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php elseif ($question['question_type'] === 'essay'): ?>
                <!-- Réponse pour question de rédaction -->
                <div class="question-options">
                    <h3>Réponse attendue</h3>
                    <p>Cette réponse sera utilisée comme guide de correction</p>
                    
                    <div class="form-group">
                        <textarea name="answer_text" class="form-control" rows="4" placeholder="Entrez la réponse attendue ici..."><?php echo isset($answer) ? htmlspecialchars($answer['answer_text']) : ''; ?></textarea>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="form-actions">
                <a href="add-questions.php?exam_id=<?php echo $exam_id; ?>" class="btn btn-secondary">Annuler</a>
                <button type="submit" name="update_question" class="btn btn-primary">Mettre à jour la question</button>
            </div>
        </form>
    </div>
</div>

<?php if ($question['question_type'] === 'qcm'): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addOptionBtn = document.getElementById('add_option');
    const optionsContainer = document.querySelector('.options-container');
    
    // Ajout d'une option pour QCM
    let optionCount = <?php echo count($options); ?>;
    addOptionBtn.addEventListener('click', function() {
        optionCount++;
        
        const newOption = document.createElement('div');
        newOption.className = 'option-item';
        newOption.innerHTML = `
            <div class="form-check">
                <input type="checkbox" name="correct_options[]" value="${optionCount - 1}" class="form-check-input">
                <input type="text" name="options[]" class="form-control" placeholder="Option ${optionCount}">
                <button type="button" class="btn btn-sm btn-danger remove-option">×</button>
            </div>
        `;
        
        optionsContainer.appendChild(newOption);
        
        // Gestion de la suppression d'option
        const removeBtn = newOption.querySelector('.remove-option');
        removeBtn.addEventListener('click', function() {
            optionsContainer.removeChild(newOption);
        });
    });
    
    // Ajout des boutons de suppression aux options existantes
    const existingOptions = document.querySelectorAll('.option-item');
    existingOptions.forEach(function(option, index) {
        // Ne pas ajouter de bouton de suppression si moins de 3 options
        if (existingOptions.length <= 2) return;
        
        const formCheck = option.querySelector('.form-check');
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn btn-sm btn-danger remove-option';
        removeBtn.textContent = '×';
        
        formCheck.appendChild(removeBtn);
        
        removeBtn.addEventListener('click', function() {
            optionsContainer.removeChild(option);
        });
    });
});
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
