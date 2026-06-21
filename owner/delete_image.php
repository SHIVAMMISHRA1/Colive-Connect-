<?php
require '../includes/auth.php';
require '../includes/db.php';

checkLogin();
requireRole('owner');

$id = intval($_GET['id']);
$room = intval($_GET['room']);

/* GET IMAGE */
$stmt = $conn->prepare("SELECT image FROM room_images WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if ($data) {
    $file = "../uploads/" . $data['image'];

    if (file_exists($file)) {
        unlink($file);
    }

    $stmt = $conn->prepare("DELETE FROM room_images WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: my_rooms.php");
exit;