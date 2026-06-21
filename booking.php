<?php
require 'includes/db.php';
require 'includes/auth.php';
require 'includes/csrf.php';

checkLogin();

/* =========================
   ONLY POST REQUEST
========================= */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: rooms.php");
    exit;
}

/* =========================
   CSRF VALIDATION
========================= */
if (!isset($_POST['csrf_token']) || !validate_csrf($_POST['csrf_token'])) {
    die("Invalid CSRF token");
}

/* =========================
   INPUTS
========================= */
$user_id  = $_SESSION['user_id'];

$room_id  = isset($_POST['room_id']) ? (int)$_POST['room_id'] : 0;
$checkin  = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';
$coupon   = isset($_POST['coupon']) ? strtoupper(trim($_POST['coupon'])) : '';

/* =========================
   VALIDATION
========================= */
if (!$room_id || !$checkin || !$checkout) {
    header("Location: room_details.php?id=$room_id&error=missing_fields");
    exit;
}

if ($checkin >= $checkout) {
    header("Location: room_details.php?id=$room_id&error=invalid_dates");
    exit;
}

/* =========================
   GET ROOM
========================= */
$stmt = $conn->prepare("
    SELECT price 
    FROM rooms 
    WHERE id=? AND status='approved'
");
$stmt->bind_param("i", $room_id);
$stmt->execute();

if ($stmt->error) {
    die("SQL Error (room fetch): " . $stmt->error);
}

$room = $stmt->get_result()->fetch_assoc();

if (!$room) {
    header("Location: rooms.php?error=room_not_found");
    exit;
}

$price = (float)$room['price'];
$discount = 0;

/* =========================
   APPLY COUPON
========================= */
if (!empty($coupon)) {

    $stmt = $conn->prepare("
        SELECT discount 
        FROM offers 
        WHERE code=? AND expiry >= CURDATE()
    ");
    $stmt->bind_param("s", $coupon);
    $stmt->execute();

    if ($stmt->error) {
        die("SQL Error (coupon): " . $stmt->error);
    }

    $offer = $stmt->get_result()->fetch_assoc();

    if ($offer) {
        $discount = (int)$offer['discount'];
    }
}

/* =========================
   FINAL PRICE
========================= */
$final_price = $price - ($price * $discount / 100);
$final_price = max(0, $final_price);

/* =========================
   AVAILABILITY CHECK (FIXED)
========================= */
$stmt = $conn->prepare("
    SELECT id 
    FROM bookings 
    WHERE room_id=? 
    AND status != 'cancelled'
    AND NOT (check_out <= ? OR check_in >= ?)
");

$stmt->bind_param("iss", $room_id, $checkin, $checkout);
$stmt->execute();

if ($stmt->error) {
    die("SQL Error (availability): " . $stmt->error);
}

if ($stmt->get_result()->num_rows > 0) {
    header("Location: room_details.php?id=$room_id&error=unavailable");
    exit;
}

/* =========================
   INSERT BOOKING
========================= */
$stmt = $conn->prepare("
    INSERT INTO bookings 
    (user_id, room_id, check_in, check_out, status, payment_status, discount, final_price)
    VALUES (?, ?, ?, ?, 'confirmed', 'pending', ?, ?)
");

$stmt->bind_param(
    "iissid",
    $user_id,
    $room_id,
    $checkin,
    $checkout,
    $discount,
    $final_price
);

$stmt->execute();

if ($stmt->error) {
    die("SQL Error (insert): " . $stmt->error);
}

/* =========================
   SUCCESS
========================= */
$_SESSION['booking_data'] = [
    'room_id' => $room_id,
    'checkin' => $checkin,
    'checkout' => $checkout,
    'price' => $price,
    'discount' => $discount,
    'final_price' => $final_price
];

header("Location: payment.php");
exit;