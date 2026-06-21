<?php
require '../includes/auth.php';
require '../includes/db.php';

checkLogin();
requireRole('owner');

/* CSRF CHECK */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

if (!hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    die("Invalid CSRF token");
}

$id = intval($_POST['id']);
$owner_id = $_SESSION['user_id'];

/* VERIFY OWNERSHIP */
$stmt = $conn->prepare("SELECT id FROM rooms WHERE id=? AND owner_id=?");
$stmt->bind_param("ii", $id, $owner_id);
$stmt->execute();

if (!$stmt->get_result()->fetch_assoc()) {
    die("Unauthorized");
}

$conn->begin_transaction();

try {

    /* DELETE IMAGE FILES */
    $stmt = $conn->prepare("SELECT image FROM room_images WHERE room_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $images = $stmt->get_result();

    while ($img = $images->fetch_assoc()) {
        $file = "../uploads/" . $img['image'];
        if (file_exists($file)) {
            unlink($file);
        }
    }

    /* DELETE IMAGE RECORDS */
    $stmt = $conn->prepare("DELETE FROM room_images WHERE room_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    /* DELETE AMENITIES */
    $stmt = $conn->prepare("DELETE FROM room_amenities WHERE room_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    /* DELETE ROOM */
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id=? AND owner_id=?");
    $stmt->bind_param("ii", $id, $owner_id);
    $stmt->execute();

    $conn->commit();

    header("Location: my_rooms.php?deleted=1");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die("Delete failed: " . $e->getMessage());
}