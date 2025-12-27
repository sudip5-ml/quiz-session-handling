<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die(json_encode(["status" => "error", "message" => "Please login"]));
}

// Start new quiz
if (!isset($_SESSION['quiz'])) {
    $_SESSION['quiz'] = [
        'current_question' => 0,
        'answers' => [],
        'score' => 0
    ];
}

echo json_encode([
    "status" => "success",
    "quiz" => $_SESSION['quiz'],
    "current_question" => $_SESSION['quiz']['current_question']
]);
?>