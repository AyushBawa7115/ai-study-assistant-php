<?php
require_once 'config/db.php';
require_once 'config/openai.php';

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
    exit();
}

$mode = trim($_POST["mode"] ?? "explain");
$userMessage = trim($_POST["message"] ?? "");

if ($userMessage === "") {
    echo json_encode(["success" => false, "message" => "Message cannot be empty."]);
    exit();
}

$systemPrompt = "";

switch ($mode) {
    case "summarize":
        $systemPrompt = "You are a study summarizer. Summarize the user's notes clearly. Use short headings and bullet points. Keep it concise but useful.";
        break;

    case "code":
        $systemPrompt = "You are a coding tutor. Explain code clearly, identify errors, and provide corrected code when needed. Be direct and beginner-friendly.";
        break;

    case "quiz":
        $systemPrompt = "You are a quiz generator. Create 5 useful quiz questions from the user's topic. Include answers after the questions.";
        break;

    case "plan":
        $systemPrompt = "You are a study planner. Create a realistic study plan with days, topics, tasks, and revision suggestions.";
        break;

    case "explain":
    default:
        $systemPrompt = "You are a helpful study assistant. Explain topics in simple words with examples and step-by-step reasoning.";
        break;
}

$payload = [
    "model" => OPENAI_MODEL,
    "input" => [
        [
            "role" => "system",
            "content" => $systemPrompt
        ],
        [
            "role" => "user",
            "content" => $userMessage
        ]
    ]
];

$ch = curl_init("https://api.openai.com/v1/responses");

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer " . OPENAI_API_KEY
    ],
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode([
        "success" => false,
        "message" => "cURL error: " . curl_error($ch)
    ]);
    curl_close($ch);
    exit();
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

if ($httpCode < 200 || $httpCode >= 300) {
    $errorMessage = $data["error"]["message"] ?? "OpenAI API request failed.";
    echo json_encode([
        "success" => false,
        "message" => $errorMessage
    ]);
    exit();
}

$aiText = "This is a demo response. Add OpenAI billing to enable real AI";

if (isset($data["output_text"])) {
    $aiText = $data["output_text"];
} elseif (isset($data["output"][0]["content"][0]["text"])) {
    $aiText = $data["output"][0]["content"][0]["text"];
} else {
    $aiText = "No response text received.";
}

$stmt = $pdo->prepare("INSERT INTO chat_history (mode, user_message, ai_response) VALUES (?, ?, ?)");
$stmt->execute([$mode, $userMessage, $aiText]);

echo json_encode([
    "success" => true,
    "response" => $aiText
]);
exit();