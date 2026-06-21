<?php
require 'includes/db.php';
require 'includes/auth.php';

checkLogin();

$user_id = $_SESSION['user_id'];
$room_id = intval($_POST['room_id'] ?? 0);

if (!$room_id) {
    die("Invalid room");
}

/* PREVENT DUPLICATE */
$stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id=? AND room_id=?");
$stmt->bind_param("ii", $user_id, $room_id);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    die("Already in wishlist ❤️");
}

/* INSERT */
$stmt = $conn->prepare("INSERT INTO wishlist(user_id, room_id) VALUES (?, ?)");
$stmt->bind_param("ii", $user_id, $room_id);
$stmt->execute();

echo "Saved to wishlist ❤️";