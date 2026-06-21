<?php
require 'includes/db.php';
require 'includes/auth.php';

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "login_required"
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status"=>"error","message"=>"invalid_method"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (!$name || !$email || !$message) {
    echo json_encode(["status"=>"error","message"=>"missing_fields"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status"=>"error","message"=>"invalid_email"]);
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO contact_messages (user_id, name, email, subject, message)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("issss", $user_id, $name, $email, $subject, $message);

if ($stmt->execute()) {
    echo json_encode(["status"=>"success","message"=>"sent"]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"server_error"]);
}