<?php
session_start();
require_once 'config.php';

// Get answer from POST
$data = json_decode(file_get_contents('php://input'), true);
$answer = $data['answer'] ?? '';

// Save to session
$_SESSION['quiz']['answers'][] = $answer;
$_SESSION['quiz']['current_question']++;

echo json_encode([
    "status" => "success",
    "message" => "Answer saved",
    "quiz" => $_SESSION['quiz']
]);
?>