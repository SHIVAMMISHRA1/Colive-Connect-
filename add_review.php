<?php
require 'includes/db.php';
require 'includes/auth.php';

checkLogin();

$user = $_SESSION['user_id'];
$room = intval($_POST['room_id']);
$rating = intval($_POST['rating']);
$comment = trim($_POST['comment']);

if ($rating < 1 || $rating > 5) {
    header("Location: room_details.php?id=$room&error=rating");
    exit;
}

$stmt = $conn->prepare("SELECT id FROM reviews WHERE user_id=? AND room_id=?");
$stmt->bind_param("ii", $user, $room);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    header("Location: room_details.php?id=$room&error=duplicate_review");
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO reviews(user_id,room_id,rating,comment)
    VALUES(?,?,?,?)
");
$stmt->bind_param("iiis",$user,$room,$rating,$comment);
$stmt->execute();

header("Location: room_details.php?id=$room&success=review_added");
exit;