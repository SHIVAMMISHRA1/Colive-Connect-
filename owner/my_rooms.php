<?php
require '../includes/auth.php';
require '../includes/db.php';
checkLogin();

if (!isOwner()) {
    die("Access Denied");
}

include '../owner/header.php';

$owner_id = $_SESSION['user_id'];

/* FETCH ROOMS */
$stmt = $conn->prepare("SELECT * FROM rooms WHERE owner_id=?");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h1 class="text-3xl font-bold mb-6">My Rooms</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

<?php while($r = $result->fetch_assoc()): ?>

<div class="bg-white rounded-lg shadow p-4">

    <!-- MAIN IMAGE -->
    <img src="/coliveconnect/uploads/<?= htmlspecialchars($r['image'] ?: 'default.jpg') ?>"
         class="w-full h-40 object-cover rounded mb-3">

    <!-- DETAILS -->
    <h3 class="font-semibold text-lg"><?= htmlspecialchars($r['title']) ?></h3>
    <p class="text-blue-600 font-bold">₹<?= $r['price'] ?></p>

    <p class="text-sm mt-1">
        Status:
        <span class="font-semibold capitalize"><?= $r['status'] ?></span>
    </p>

    <!-- ACTIONS -->
    <div class="mt-3 flex gap-2">
        <a href="edit_room.php?id=<?= $r['id'] ?>"
           class="bg-blue-500 text-white px-3 py-1 rounded text-sm">Edit</a>

        <a href="delete_room.php?id=<?= $r['id'] ?>"
           class="bg-red-500 text-white px-3 py-1 rounded text-sm">Delete</a>
    </div>

    <hr class="my-3">

    <!-- IMAGE SECTION -->
    <h4 class="font-semibold mb-2">Images</h4>

    <?php
    //  FETCH IMAGES FOR THIS ROOM
    $imgStmt = $conn->prepare("SELECT * FROM room_images WHERE room_id=?");
    $imgStmt->bind_param("i", $r['id']);
    $imgStmt->execute();
    $imgRes = $imgStmt->get_result();
    ?>

    <div class="flex flex-wrap gap-2">

    <?php if($imgRes->num_rows > 0): ?>

        <?php while($img = $imgRes->fetch_assoc()): ?>

            <div class="text-center">
                <img src="/coliveconnect/uploads/<?= htmlspecialchars($img['image']) ?>"
                     class="w-16 h-16 object-cover rounded">

                <a href="delete_image.php?id=<?= $img['id'] ?>&room=<?= $r['id'] ?>"
                   class="text-red-500 text-xs">Delete</a>
            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p class="text-gray-400 text-sm">No images</p>

    <?php endif; ?>

    </div>

</div>

<?php endwhile; ?>

</div>

<?php include '../includes/footer.php'; ?>