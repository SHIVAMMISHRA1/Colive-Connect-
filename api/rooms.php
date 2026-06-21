<?php
require '../includes/db.php';

header('Content-Type: application/json');

$location = $_GET['location'] ?? '';
$min = intval($_GET['min_price'] ?? 0);
$max = intval($_GET['max_price'] ?? 100000);

$sql = "SELECT * FROM rooms WHERE status='approved' AND price BETWEEN ? AND ?";
$params = [$min, $max];
$types = "ii";

if (!empty($location)) {
    $sql .= " AND location LIKE ?";
    $params[] = "%$location%";
    $types .= "s";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();

$result = $stmt->get_result();

echo json_encode($result->fetch_all(MYSQLI_ASSOC));