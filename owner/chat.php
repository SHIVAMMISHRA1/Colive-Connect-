<?php
require '../includes/auth.php';
require '../includes/db.php';
checkLogin();

if (!isOwner()) die("Access Denied");

include '../includes/header.php';

$owner_id = $_SESSION['user_id'];
$room_id = intval($_GET['room_id']);
$user_id = intval($_GET['user_id']);

/* SEND MESSAGE */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = trim($_POST['message']);

    if ($msg) {
        $stmt = $conn->prepare("
            INSERT INTO messages (sender_id, receiver_id, room_id, message)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiis", $owner_id, $user_id, $room_id, $msg);
        $stmt->execute();
    }
}

/* FETCH CHAT */
$stmt = $conn->prepare("
    SELECT * FROM messages
    WHERE room_id = ?
    AND (
        (sender_id = ? AND receiver_id = ?)
        OR
        (sender_id = ? AND receiver_id = ?)
    )
    ORDER BY id ASC
");

$stmt->bind_param("iiiii", 
    $room_id, 
    $owner_id, $user_id,
    $user_id, $owner_id
);

$stmt->execute();
$messages = $stmt->get_result();
?>

<h2 class="text-xl font-bold mb-4">Chat</h2>

<div class="bg-white p-4 rounded shadow h-96 overflow-y-scroll mb-4">

<?php while($m = $messages->fetch_assoc()): ?>
    <div class="<?= $m['sender_id'] == $owner_id ? 'text-right' : 'text-left' ?> mb-2">
        <span class="inline-block px-3 py-2 rounded 
        <?= $m['sender_id'] == $owner_id ? 'bg-blue-500 text-white' : 'bg-gray-200' ?>">
            <?= htmlspecialchars($m['message']) ?>
        </span>
    </div>
<?php endwhile; ?>

</div>

<form method="POST" class="flex gap-2">
    <input name="message" class="flex-1 border p-2 rounded" placeholder="Type message..." required>
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Send</button>
</form>

<?php include '../includes/footer.php'; ?>