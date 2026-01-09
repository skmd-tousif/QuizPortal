<?php
session_start();
require "../config/db.php";
require "../services/QuizService.php";

if (!isset($_SESSION['questions'])) {
    $stmt = $pdo->prepare("INSERT INTO users (email) VALUES (?)");
    $stmt->execute([$_POST['email']]);
    $_SESSION['user_id'] = $pdo->lastInsertId();

    $_SESSION['questions'] = QuizService::fetchQuestions();
    $_SESSION['start_time'] = time();
}

$questions = $_SESSION['questions'];
$total = count($questions);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/quiz.js" defer></script>
</head>
<body>

<div class="timer" id="timer"></div>

<div class="quiz-layout">

    <!-- LEFT PANEL -->
    <div class="question-nav">
        <?php foreach ($questions as $i => $q): ?>
            <button type="button"
                    id="nav<?= $i ?>"
                    onclick="showQuestion(<?= $i ?>)">
                <?= $i + 1 ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- RIGHT PANEL -->
    <div class="question-area">
        <form method="POST" action="submit.php" id="quizForm">

            <?php foreach ($questions as $i => $q):
                $options = QuizService::prepareOptions($q);
            ?>
                <div class="question single-question" id="q<?= $i ?>">
                    <h3><?= htmlspecialchars_decode($q['question']) ?></h3>

                    <?php foreach ($options as $opt): ?>
                        <label class="option">
                            <input type="radio"
                                   name="answers[<?= $i ?>]"
                                   value="<?= htmlspecialchars($opt) ?>"
                                   onchange="markAnswered(<?= $i ?>)">
                            <?= htmlspecialchars($opt) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

            <!-- NAVIGATION -->
            <div class="nav-controls">
                <button type="button" onclick="prevQuestion()">◀ Previous</button>
                <button type="button" onclick="nextQuestion()">Next ▶</button>
            </div>

            <button class="submit-btn" type="submit">
                Submit Quiz
            </button>

        </form>
    </div>

</div>

<script>
    startTimer(1800);     // 30 minutes
    showQuestion(0);      // ✅ FIRST QUESTION VISIBLE BY DEFAULT
</script>

</body>
</html>
