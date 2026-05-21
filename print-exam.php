<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Vérification des paramètres
if (!isset($_GET['exam_id']) || !is_numeric($_GET['exam_id']) || !isset($_GET['type'])) {
    header('Location: my-exams.php');
    exit;
}

$exam_id = (int)$_GET['exam_id'];
$type = $_GET['type']; // 'exam' ou 'correction'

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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($exam['title']); ?> - <?php echo $type === 'exam' ? 'Sujet' : 'Correction'; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .print-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 20px;
        }
        .exam-meta {
            margin-bottom: 20px;
        }
        .question-item {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .question-header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .question-number {
            font-weight: bold;
            margin-right: 10px;
        }
        .question-type {
            font-style: italic;
            margin-right: 10px;
            color: #666;
        }
        .question-points {
            font-weight: bold;
        }
        .question-content {
            margin-left: 20px;
        }
        .options-list {
            margin-top: 10px;
            list-style-type: <?php echo $type === 'exam' ? 'disc' : 'none'; ?>;
        }
        .option-item {
            margin-bottom: 5px;
        }
        .correct-option {
            font-weight: bold;
            color: #2c7be5;
        }
        .essay-answer {
            margin-top: 15px;
            padding: 10px;
            border: 1px dashed #ccc;
            background-color: #f9f9f9;
        }
        .print-footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.8em;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 0;
            }
            .question-item {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="print-header">
        <h1><?php echo htmlspecialchars($exam['title']); ?></h1>
        <h2><?php echo $type === 'exam' ? 'SUJET D\'EXAMEN' : 'CORRECTION'; ?></h2>
    </div>
    
    <div class="exam-meta">
        <?php if (!empty($exam['subject'])): ?>
            <p><strong>Matière:</strong> <?php echo htmlspecialchars($exam['subject']); ?></p>
        <?php endif; ?>
        <?php if (!empty($exam['duration'])): ?>
            <p><strong>Durée:</strong> <?php echo $exam['duration']; ?> minutes</p>
        <?php endif; ?>
        <?php if (!empty($exam['description']) && $type === 'correction'): ?>
            <p><strong>Description:</strong> <?php echo htmlspecialchars($exam['description']); ?></p>
        <?php endif; ?>
        <p><strong>Date:</strong> <?php echo date('d/m/Y'); ?></p>
    </div>
    
    <div class="questions-container">
        <?php foreach ($questions as $index => $question): ?>
            <div class="question-item">
                <div class="question-header">
                    <span class="question-number">Question <?php echo $index + 1; ?></span>
                    <span class="question-type">
                        <?php 
                            switch($question['question_type']) {
                                case 'qcm': echo 'QCM'; break;
                                case 'true_false': echo 'Vrai/Faux'; break;
                                case 'essay': echo 'Rédaction'; break;
                            }
                        ?>
                    </span>
                    <span class="question-points">(<?php echo $question['points']; ?> points)</span>
                </div>
                <div class="question-content">
                    <p><?php echo htmlspecialchars($question['question_text']); ?></p>
                    
                    <?php if ($question['question_type'] === 'qcm' || $question['question_type'] === 'true_false'): ?>
                        <ul class="options-list">
                            <?php foreach ($question['options'] as $option): ?>
                                <li class="option-item <?php echo ($type === 'correction' && $option['is_correct']) ? 'correct-option' : ''; ?>">
                                    <?php echo htmlspecialchars($option['option_text']); ?>
                                    <?php if ($type === 'correction' && $option['is_correct']): ?>
                                        <span> ✓</span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php elseif ($question['question_type'] === 'essay'): ?>
                        <?php if ($type === 'exam'): ?>
                            <div class="essay-space">
                                <p>Espace de réponse:</p>
                                <div style="height: 200px; border: 1px solid #ccc;"></div>
                            </div>
                        <?php else: ?>
                            <?php if (isset($question['answer'])): ?>
                                <div class="essay-answer">
                                    <h4>Réponse attendue:</h4>
                                    <div><?php echo nl2br(htmlspecialchars($question['answer']['answer_text'])); ?></div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="print-footer">
        <p>Document généré par Examlap - <?php echo date('d/m/Y H:i'); ?></p>
    </div>
    
    <div class="no-print" style="margin-top: 30px; text-align: center;">
        <button onclick="window.print()">Imprimer</button>
        <button onclick="window.close()">Fermer</button>
    </div>
</body>
</html>
