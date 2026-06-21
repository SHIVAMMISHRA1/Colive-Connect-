<?php
require '../includes/db.php';
require '../includes/auth.php';

checkLogin();
if (!isAdmin()) die("Access Denied");

$id = intval($_GET['id']);

/* PREVENT SELF DELETE */
if ($id == $_SESSION['user_id']) {
    die("Cannot delete yourself");
}

$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: users.php");
exit;