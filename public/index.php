<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Start Quiz</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="centered">
<form method="POST" action="quiz.php" class="card">
    <h2>Start Quiz</h2>
    <input type="email" name="email" required placeholder="Enter your email">
    <button type="submit">Start</button>
</form>
</body>
</html>
