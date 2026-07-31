<?php
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Question ID is missing");
}

$stmt = $pdo->prepare("
    DELETE FROM assessment_questions
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location: questions.php");
exit();
?>