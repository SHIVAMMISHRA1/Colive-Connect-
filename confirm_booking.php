<?php
require 'includes/auth.php';
require 'includes/db.php';

checkLogin();

if (!isset($_SESSION['booking_data'])) {
    header("Location: rooms.php");
    exit;
}

$data = $_SESSION['booking_data'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    INSERT INTO bookings 
    (user_id, room_id, check_in, check_out, status, payment_status, discount, final_price)
    VALUES (?, ?, ?, ?, 'confirmed', 'paid', ?, ?)
");

$stmt->bind_param(
    "iissid",
    $user_id,
    $data['room_id'],
    $data['checkin'],
    $data['checkout'],
    $data['discount'],
    $data['final_price']
);

$stmt->execute();

/* CLEAR SESSION */
unset($_SESSION['booking_data']);

header("Location: payment_success.php");
exit;