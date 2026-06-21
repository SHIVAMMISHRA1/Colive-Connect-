<?php 
require '../includes/auth.php';
require '../includes/db.php';
require '../includes/csrf.php';

checkLogin();
requireRole('customer');

include '../includes/header.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT rooms.*, 
           (SELECT image FROM room_images WHERE room_id = rooms.id LIMIT 1) as img
    FROM wishlist
    JOIN rooms ON wishlist.room_id = rooms.id
    WHERE wishlist.user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!-- PAGE WRAPPER -->
<div class="min-h-screen flex flex-col bg-gray-100">

<!-- MAIN CONTENT -->
<main class="flex-grow">

<!-- HERO -->
<section class="relative py-20 bg-gradient-to-br from-blue-500 via-indigo-600 to-blue-700 text-white overflow-hidden">

    <div class="absolute w-96 h-96 bg-white opacity-20 blur-3xl rounded-full top-10 left-10"></div>

    <div class="absolute w-96 h-96 bg-yellow-300 opacity-20 blur-3xl rounded-full bottom-10 right-10"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 text-center">

        <h1 class="text-4xl font-bold mb-4">
            My Wishlist ❤️
        </h1>

        <p class="text-white/80">
            Your saved rooms in one place
        </p>

    </div>

</section>

<!-- CONTENT -->
<section class="py-16 px-6">

<div class="max-w-7xl mx-auto">

<?php if ($result->num_rows > 0): ?>

<div id="wishlistGrid" class="grid grid-cols-1 md:grid-cols-3 gap-8">

<?php while($r = $result->fetch_assoc()): ?>

<div id="room-<?= $r['id'] ?>"
     class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition overflow-hidden group">

    <?php $image = $r['img'] ?: 'default.jpg'; ?>

    <!-- IMAGE -->
    <div class="relative overflow-hidden">

        <img src="/coliveconnect/uploads/<?= htmlspecialchars($image) ?>"
             class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">

        <span class="absolute top-3 right-3 bg-white px-3 py-1 rounded-full text-sm shadow">
            ₹<?= intval($r['price']) ?>/mo
        </span>

    </div>

    <!-- CONTENT -->
    <div class="p-5">

        <h3 class="font-semibold text-lg">
            <?= htmlspecialchars($r['title']) ?>
        </h3>

        <p class="text-gray-500 text-sm">
            <?= htmlspecialchars($r['location']) ?>
        </p>

        <div class="flex justify-between items-center mt-4">

            <a href="../room_details.php?id=<?= $r['id'] ?>"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
               View
            </a>

            <button onclick="removeWishlist(<?= $r['id'] ?>)"
                class="text-red-500 text-xl hover:scale-125 transition">
                Delete
            </button>

        </div>

    </div>

</div>

<?php endwhile; ?>

</div>

<?php else: ?>

<div id="emptyState" class="text-center py-20">

    <h2 class="text-2xl font-semibold text-gray-600 mb-4">
        Your wishlist is empty 😕
    </h2>

    <p class="text-gray-500 mb-6">
        Start exploring and save rooms you like
    </p>

    <a href="../rooms.php"
       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
       Browse Rooms
    </a>

</div>

<?php endif; ?>

</div>
</section>

</main>

</div>

<!-- JS -->
<script>
function removeWishlist(roomId) {

    if (!confirm("Remove this room from wishlist?")) return;

    fetch('remove_wishlist.php', {
        method: 'POST',

        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },

        body: 'room_id=' + roomId + '&csrf_token=<?= csrf_token() ?>'
    })

    .then(res => res.json())

    .then(data => {

        if (data.success) {

            // REMOVE CARD
            const card = document.getElementById("room-" + roomId);

            if (card) {
                card.remove();
            }

            // CHECK IF EMPTY
            const grid = document.getElementById("wishlistGrid");

            if (grid && grid.children.length === 0) {

                grid.innerHTML = `
                    <div class="col-span-3 text-center py-20">

                        <h2 class="text-2xl font-semibold text-gray-600 mb-4">
                            Your wishlist is empty 😕
                        </h2>

                        <p class="text-gray-500 mb-6">
                            Start exploring and save rooms you like
                        </p>

                        <a href="../rooms.php"
                           class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                           Browse Rooms
                        </a>

                    </div>
                `;
            }

        } else {

            alert(data.message || "Failed to remove");

        }

    })

    .catch(() => {

        alert("Something went wrong");

    });
}
</script>

<?php include '../includes/footer.php'; ?>