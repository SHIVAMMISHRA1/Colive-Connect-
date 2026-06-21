<?php
require '../includes/auth.php';
require '../includes/db.php';

checkLogin();
requireRole('owner');

include '../owner/header.php';

$owner_id = $_SESSION['user_id'];

/* CSRF */
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

/* GET ROOM */
$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM rooms WHERE id=? AND owner_id=?");
$stmt->bind_param("ii", $id, $owner_id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();

if (!$room) {
    die("Room not found or unauthorized");
}

$errors = [];
$success = "";

/* UPDATE */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        die("Invalid CSRF token");
    }

    $title = trim($_POST['title']);
    $location = trim($_POST['location']);
    $price = floatval($_POST['price']);
    $desc = trim($_POST['description']);
    $type = $_POST['type'];

    if (!$title || !$location || !$price || !$type) {
        $errors[] = "All fields required";
    }

    if ($price <= 0) {
        $errors[] = "Invalid price";
    }

    if (empty($errors)) {

        $stmt = $conn->prepare("
            UPDATE rooms 
            SET title=?, location=?, price=?, description=?, type=?, status='pending'
            WHERE id=? AND owner_id=?
        ");

        $stmt->bind_param("ssdssii",
            $title,
            $location,
            $price,
            $desc,
            $type,
            $id,
            $owner_id
        );

        $stmt->execute();

        $success = "Room updated. Awaiting admin approval.";
    }
}
?>

<h1 class="text-3xl font-bold mb-6">Edit Room</h1>

<?php if ($errors): ?>
<div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
    <?php foreach ($errors as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($success): ?>
<div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
    <?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>

<form method="POST" class="bg-white p-6 rounded shadow max-w-2xl">

<input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

<input name="title" value="<?= htmlspecialchars($room['title']) ?>"
       class="w-full p-3 border rounded mb-4">

<input name="location" value="<?= htmlspecialchars($room['location']) ?>"
       class="w-full p-3 border rounded mb-4">

<input name="price" type="number" step="0.01"
       value="<?= $room['price'] ?>"
       class="w-full p-3 border rounded mb-4">

<textarea name="description"
          class="w-full p-3 border rounded mb-4"><?= htmlspecialchars($room['description']) ?></textarea>

<select name="type" class="w-full p-3 border rounded mb-4">
    <option value="furnished" <?= $room['type']=='furnished'?'selected':'' ?>>Furnished</option>
    <option value="semi" <?= $room['type']=='semi'?'selected':'' ?>>Semi Furnished</option>
    <option value="unfurnished" <?= $room['type']=='unfurnished'?'selected':'' ?>>Unfurnished</option>
</select>

<button class="bg-blue-600 text-white px-6 py-2 rounded">
    Update Room
</button>

</form>

<?php include '../includes/footer.php'; ?>