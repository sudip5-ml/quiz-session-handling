<?php
session_start();
require_once 'config.php';

$score = 0;
$answers = $_SESSION['quiz']['answers'] ?? [];

// Compare each answer with correct answer from DB
foreach ($answers as $index => $user_answer) {
    // Get correct answer for question $index from database
    // if ($user_answer == $correct_answer) $score++;
}

$_SESSION['quiz']['score'] = $score;

echo json_encode([
    "status" => "success",
    "score" => $score,
    "total" => count($answers),
    "answers" => $answers
]);
?>