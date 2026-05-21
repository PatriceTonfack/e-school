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

$success = '';
$error = '';

// Récupération des questions existantes
$stmt = $pdo->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY question_order ASC");
$stmt->execute([$exam_id]);
$questions = $stmt->fetchAll();

// Traitement de l'ajout d'une question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $question_text = trim($_POST['question_text']);
    $question_type = $_POST['question_type'];
    $points = (int)$_POST['points'];
    
    if (empty($question_text)) {
        $error = 'Le texte de la question est requis';
    } else {
        // Déterminer l'ordre de la question
        $stmt = $pdo->prepare("SELECT MAX(question_order) as max_order FROM questions WHERE exam_id = ?");
        $stmt->execute([$exam_id]);
        $result = $stmt->fetch();
        $question_order = ($result['max_order'] !== null) ? $result['max_order'] + 1 : 1;
        
        // Ajout de la question
        $stmt = $pdo->prepare("INSERT INTO questions (exam_id, question_text, question_type, points, question_order) 
                              VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$exam_id, $question_text, $question_type, $points, $question_order])) {
            $question_id = $pdo->lastInsertId();
            
            // Traitement des options pour QCM et Vrai/Faux
            if ($question_type === 'qcm' || $question_type === 'true_false') {
                $options = isset($_POST['options']) ? $_POST['options'] : array();
                $correct_options = isset($_POST['correct_options']) ? $_POST['correct_options'] : array();
                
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
            if ($question_type === 'essay') {
                $answer_text = trim(isset($_POST['answer_text']) ? $_POST['answer_text'] : array());
                
                $stmt = $pdo->prepare("INSERT INTO question_answers (question_id, answer_text) VALUES (?, ?)");
                $stmt->execute([$question_id, $answer_text]);
            }
            
            $success = 'Question ajoutée avec succès';
            
            // Rafraîchir la liste des questions
            $stmt = $pdo->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY question_order ASC");
            $stmt->execute([$exam_id]);
            $questions = $stmt->fetchAll();
        } else {
            $error = 'Une erreur est survenue lors de l\'ajout de la question';
        }
    }
}

// Finalisation de l'examen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalize_exam'])) {
    header("Location: preview-exam.php?exam_id=$exam_id");
    exit;
}

include 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>Ajouter des questions à l'examen</h1>
        <p>Titre: <?php echo htmlspecialchars($exam['title']); ?></p>
    </div>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="questions-container">
        <h2>Questions existantes (<?php echo count($questions); ?>)</h2>
        
        <?php if (count($questions) > 0): ?>
            <div class="questions-list">
                <?php foreach ($questions as $index => $question): ?>
                    <div class="question-item">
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
                            <?php echo htmlspecialchars($question['question_text']); ?>
                        </div>
                        <div class="question-actions">
                            <a href="edit-question.php?question_id=<?php echo $question['id']; ?>" class="btn btn-sm btn-secondary">Modifier</a>
                            <a href="delete-question.php?question_id=<?php echo $question['id']; ?>&exam_id=<?php echo $exam_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette question ?')">Supprimer</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-questions">
                <p>Aucune question n'a encore été ajoutée à cet examen.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="add-question-form">
        <h2>Ajouter une nouvelle question</h2>
        
        <form method="POST" action="add-questions.php?exam_id=<?php echo $exam_id; ?>" id="questionForm">
            <div class="form-group">
                <label for="question_text">Texte de la question *</label>
                <textarea id="question_text" name="question_text" class="form-control" rows="3" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="question_type">Type de question *</label>
                <select id="question_type" name="question_type" class="form-control" required>
                    <option value="qcm">QCM (Choix multiple)</option>
                    <option value="true_false">Vrai/Faux</option>
                    <option value="essay">Question de rédaction</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="points">Points</label>
                <input type="number" id="points" name="points" class="form-control" min="1" value="1">
            </div>
            
            <!-- Options pour QCM -->
            <div id="qcm_options" class="question-options">
                <h3>Options de réponse</h3>
                <p>Cochez les réponses correctes</p>
                
                <div class="options-container">
                    <div class="option-item">
                        <div class="form-check">
                            <input type="checkbox" name="correct_options[]" value="0" class="form-check-input">
                            <input type="text" name="options[]" class="form-control" placeholder="Option 1">
                        </div>
                    </div>
                    <div class="option-item">
                        <div class="form-check">
                            <input type="checkbox" name="correct_options[]" value="1" class="form-check-input">
                            <input type="text" name="options[]" class="form-control" placeholder="Option 2">
                        </div>
                    </div>
                </div>
                
                <button type="button" id="add_option" class="btn btn-sm btn-secondary">Ajouter une option</button>
            </div>
            
            <!-- Options pour Vrai/Faux -->
            <div id="true_false_options" class="question-options" style="display: none;">
                <h3>Options de réponse</h3>
                <p>Sélectionnez la réponse correcte</p>
                
                <div class="options-container">
                    <div class="option-item">
                        <div class="form-check">
                            <input type="radio" name="correct_options[]" value="0" class="form-check-input" checked>
                            <input type="text" name="options[]" class="form-control" value="Vrai" readonly>
                        </div>
                    </div>
                    <div class="option-item">
                        <div class="form-check">
                            <input type="radio" name="correct_options[]" value="1" class="form-check-input">
                            <input type="text" name="options[]" class="form-control" value="Faux" readonly>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Réponse pour question de rédaction -->
            <div id="essay_answer" class="question-options" style="display: none;">
                <h3>Réponse attendue</h3>
                <p>Cette réponse sera utilisée comme guide de correction</p>
                
                <div class="form-group">
                    <textarea name="answer_text" class="form-control" rows="4" placeholder="Entrez la réponse attendue ici..."></textarea>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" name="add_question" class="btn btn-primary">Ajouter cette question</button>
            </div>
        </form>
    </div>
    
    <div class="finalize-actions">
        <form method="POST" action="add-questions.php?exam_id=<?php echo $exam_id; ?>">
            <a href="my-exams.php" class="btn btn-secondary">Retour à mes examens</a>
            <button type="submit" name="finalize_exam" class="btn btn-success" <?php echo count($questions) === 0 ? 'disabled' : ''; ?>>
                Finaliser l'examen
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const questionTypeSelect = document.getElementById('question_type');
    const qcmOptions = document.getElementById('qcm_options');
    const trueFalseOptions = document.getElementById('true_false_options');
    const essayAnswer = document.getElementById('essay_answer');
    const addOptionBtn = document.getElementById('add_option');
    const optionsContainer = qcmOptions.querySelector('.options-container');
    
    // Gestion du changement de type de question
    questionTypeSelect.addEventListener('change', function() {
        const selectedType = this.value;
        
        // Cacher toutes les options
        qcmOptions.style.display = 'none';
        trueFalseOptions.style.display = 'none';
        essayAnswer.style.display = 'none';
        
        // Afficher les options correspondantes
        if (selectedType === 'qcm') {
            qcmOptions.style.display = 'block';
        } else if (selectedType === 'true_false') {
            trueFalseOptions.style.display = 'block';
        } else if (selectedType === 'essay') {
            essayAnswer.style.display = 'block';
        }
    });
    
    // Ajout d'une option pour QCM
    let optionCount = 2;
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
});
</script>

<?php include 'includes/footer.php'; ?>
