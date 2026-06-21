<?php
require '../includes/db.php';
require '../includes/auth.php';

checkLogin();
if (!isAdmin()) {
    require '../includes/header.php';
    denyAccess();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("UPDATE rooms SET status='rejected' WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: rooms.php");
exit;