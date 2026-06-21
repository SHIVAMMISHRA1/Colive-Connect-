<?php
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/csrf.php';

checkLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

if (!validate_csrf($_POST['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF']);
    exit;
}

$user_id = $_SESSION['user_id'];
$room_id = intval($_POST['room_id'] ?? 0);

if (!$room_id) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id=? AND room_id=?");
$stmt->bind_param("ii", $user_id, $room_id);
$stmt->execute();

echo json_encode(['success' => true]);