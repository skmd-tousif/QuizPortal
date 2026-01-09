<?php
session_start();
require "../config/db.php";

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
SELECT q.question, q.correct_answer, a.user_answer
FROM answers a
JOIN questions q ON a.question_id = q.id
WHERE a.user_id = ?
");
$stmt->execute([$user_id]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>Report</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h2>Quiz Report</h2>

<?php foreach ($data as $d): ?>
<div class="report-card">
    <p><b>Q:</b> <?= htmlspecialchars_decode($d['question']) ?></p>
    <p><b>Your Answer:</b> <?= $d['user_answer'] ?? 'Not Attempted' ?></p>
    <p><b>Correct:</b> <?= $d['correct_answer'] ?></p>
</div>
<?php endforeach; ?>
</body>
</html>
