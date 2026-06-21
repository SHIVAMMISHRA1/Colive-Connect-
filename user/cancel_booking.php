<?php
require '../includes/auth.php';
require '../includes/db.php';

checkLogin();
requireRole('customer');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

if (!hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    die("Invalid CSRF token");
}

$id = intval($_POST['id'] ?? 0);
$user_id = $_SESSION['user_id'];

/* CHECK OWNERSHIP + STATUS */
$stmt = $conn->prepare("
    SELECT status FROM bookings WHERE id=? AND user_id=?
");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

if (!$res) {
    die("Booking not found");
}

if ($res['status'] === 'cancelled') {
    die("Already cancelled");
}

$stmt = $conn->prepare("
    UPDATE bookings SET status='cancelled' 
    WHERE id=? AND user_id=?
");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

header("Location: dashboard.php?cancelled=1");
exit;