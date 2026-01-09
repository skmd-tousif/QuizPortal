<?php
session_start();
require "../config/db.php";

$user_id = $_SESSION['user_id'];
$questions = $_SESSION['questions'];

foreach ($questions as $i => $q) {
    $stmt = $pdo->prepare(
        "INSERT INTO questions (question, correct_answer) VALUES (?, ?)"
    );
    $stmt->execute([$q['question'], $q['correct_answer']]);
    $qid = $pdo->lastInsertId();

    $ua = $_POST['answers'][$i] ?? null;
    $stmt = $pdo->prepare(
        "INSERT INTO answers (user_id, question_id, user_answer) VALUES (?, ?, ?)"
    );
    $stmt->execute([$user_id, $qid, $ua]);
}

header("Location: report.php");
