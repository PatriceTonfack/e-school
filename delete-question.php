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
if (!isset($_GET['question_id']) || !is_numeric($_GET['question_id']) || !isset($_GET['exam_id']) || !is_numeric($_GET['exam_id'])) {
    header('Location: my-exams.php');
    exit;
}

$question_id = (int)$_GET['question_id'];
$exam_id = (int)$_GET['exam_id'];

// Vérification que l'examen appartient à l'utilisateur
$stmt = $pdo->prepare("SELECT e.* FROM exams e 
                      JOIN questions q ON e.id = q.exam_id 
                      WHERE q.id = ? AND e.user_id = ?");
$stmt->execute([$question_id, $_SESSION['user_id']]);
$exam = $stmt->fetch();

if (!$exam) {
    header('Location: my-exams.php');
    exit;
}

// Suppression de la question
$stmt = $pdo->prepare("DELETE FROM questions WHERE id = ?");
$stmt->execute([$question_id]);

// Redirection vers la page d'ajout de questions
header("Location: add-questions.php?exam_id=$exam_id");
exit;
?>
