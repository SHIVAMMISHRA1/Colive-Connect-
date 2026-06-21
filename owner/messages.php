<?php
require '../includes/auth.php';
require '../includes/db.php';
checkLogin();

if (!isOwner()) die("Access Denied");

include '../owner/header.php';

$owner_id = $_SESSION['user_id'];

/* FETCH ALL CONVERSATIONS */
$stmt = $conn->prepare("
    SELECT DISTINCT m.room_id, r.title, u.id as user_id, u.name as customer
    FROM messages m
    JOIN rooms r ON m.room_id = r.id
    JOIN users u ON m.sender_id = u.id
    WHERE r.owner_id = ?
");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$conversations = $stmt->get_result();
?>

<h2 class="text-2xl font-bold mb-4">Customer Chats</h2>

<div class="space-y-4">
<?php while($c = $conversations->fetch_assoc()): ?>
<a href="chat.php?room_id=<?= $c['room_id'] ?>&user_id=<?= $c['user_id'] ?>">       class="block p-4 bg-white shadow rounded hover:bg-gray-100">
        <strong><?= $c['title'] ?></strong><br>
        Customer: <?= $c['customer'] ?>
    </a>
<?php endwhile; ?>
</div>

<?php include '../includes/footer.php'; ?>