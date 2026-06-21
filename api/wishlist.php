<?php
require '../includes/db.php';
require '../includes/auth.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "login_required"
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];
$room_id = intval($_POST['room_id'] ?? 0);

if (!$room_id) {
    echo json_encode([
        "status" => "error",
        "message" => "invalid_room"
    ]);
    exit;
}

/* CHECK IF ALREADY EXISTS */
$check = $conn->prepare("SELECT id FROM wishlist WHERE user_id=? AND room_id=?");
$check->bind_param("ii", $user_id, $room_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    /* REMOVE (TOGGLE OFF) */
    $del = $conn->prepare("DELETE FROM wishlist WHERE user_id=? AND room_id=?");
    $del->bind_param("ii", $user_id, $room_id);
    $del->execute();

    echo json_encode([
        "status" => "removed"
    ]);
} else {
    /* ADD */
    $stmt = $conn->prepare("INSERT INTO wishlist (user_id, room_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $room_id);
    $stmt->execute();

    echo json_encode([
        "status" => "added"
    ]);
}