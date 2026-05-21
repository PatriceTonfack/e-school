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

// Suppression de l'examen
$stmt = $pdo->prepare("DELETE FROM exams WHERE id = ?");
$stmt->execute([$exam_id]);

// Redirection vers la liste des examens
header('Location: my-exams.php');
exit;
?>
