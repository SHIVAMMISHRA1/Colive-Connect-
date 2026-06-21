<?php
require_once 'includes/header.php';
require_once 'includes/db.php';
require_once 'includes/csrf.php';

$id = intval($_GET['id'] ?? 0);

/* FETCH ROOM */
$stmt = $conn->prepare("SELECT * FROM rooms WHERE id=? AND status='approved'");
$stmt->bind_param("i", $id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();

if (!$room) {
    echo '<div class="text-center py-20">
    <h2 class="text-2xl font-bold text-gray-700">Room not found</h2>
    <a href="rooms.php" class="text-blue-500 underline">Browse Rooms</a>
    </div>';
    require_once 'includes/footer.php';
    exit;
}

/* IMAGES */
$stmt = $conn->prepare("SELECT * FROM room_images WHERE room_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$images = $stmt->get_result();

/* REVIEWS */
$stmt = $conn->prepare("SELECT * FROM reviews WHERE room_id=? ORDER BY id DESC");
$stmt->bind_param("i", $id);
$stmt->execute();
$reviews = $stmt->get_result();

/* AVG RATING */
$stmt = $conn->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM reviews WHERE room_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ratingData = $stmt->get_result()->fetch_assoc();

$avgRating = round($ratingData['avg_rating'], 1);
$totalReviews = $ratingData['total'];
?>

<!-- HERO -->
<section class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white py-12">
    <div class="max-w-6xl mx-auto px-6">
        <h1 class="text-4xl font-bold"><?= htmlspecialchars($room['title']) ?></h1>
        <p class="text-blue-100 mt-2">📍 <?= htmlspecialchars($room['location']) ?></p>

        <?php if ($totalReviews > 0): ?>
            <p class="mt-2 text-yellow-300 font-semibold">
                ⭐ <?= $avgRating ?> (<?= $totalReviews ?> reviews)
            </p>
        <?php endif; ?>
    </div>
</section>

<div class="max-w-6xl mx-auto p-6">

    <!-- IMAGES -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <?php if ($images->num_rows > 0): ?>
            <?php while ($img = $images->fetch_assoc()): ?>
                <img src="/coliveconnect/uploads/<?= htmlspecialchars($img['image']) ?>"
                    class="w-full h-64 object-cover rounded-xl shadow hover:scale-105 transition">
            <?php endwhile; ?>
        <?php else: ?>
            <img src="/coliveconnect/uploads/<?= htmlspecialchars($room['image'] ?: 'default.jpg') ?>"
                class="w-full h-64 object-cover rounded-xl shadow">
        <?php endif; ?>
    </div>

    <div class="grid md:grid-cols-2 gap-8">

        <!-- LEFT -->
        <div>

            <h2 class="text-2xl text-blue-600 font-bold mb-3">
                ₹<?= htmlspecialchars($room['price']) ?>/month
            </h2>

            <p class="text-gray-700 mb-6">
                <?= nl2br(htmlspecialchars($room['description'])) ?>
            </p>

            <!-- REVIEW FORM -->
            <?php if (isset($_SESSION['user_id'])): ?>

                <form action="add_review.php" method="POST"
                    onsubmit="return validateRating()"
                    class="bg-gray-100 p-4 rounded-lg mb-6">

                    <h4 class="font-semibold mb-3">Add Review</h4>

                    <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <!-- ⭐ STAR RATING -->
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">Rating</label>

                        <div id="starRating" class="flex space-x-2 text-3xl cursor-pointer">
                            <span data-value="1">☆</span>
                            <span data-value="2">☆</span>
                            <span data-value="3">☆</span>
                            <span data-value="4">☆</span>
                            <span data-value="5">☆</span>
                        </div>

                        <input type="hidden" name="rating" id="ratingInput" required>
                    </div>

                    <!-- COMMENT -->
                    <textarea name="comment" required
                        placeholder="Write your review..."
                        class="w-full border p-2 rounded mb-3"></textarea>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Submit Review
                    </button>

                </form>

            <?php else: ?>
                <p class="text-sm text-gray-500 mb-4">
                    Please <a href="auth/login.php" class="text-blue-500 underline">login</a> to add a review.
                </p>
            <?php endif; ?>

            <!-- ALERTS -->
            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-100 text-red-600 p-3 rounded mb-4">
                    <?php
                    if ($_GET['error'] == 'rating') echo "Please select a rating.";
                    if ($_GET['error'] == 'duplicate_review') echo "You already reviewed this room.";
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-100 text-green-600 p-3 rounded mb-4">
                    Review added successfully!
                </div>
            <?php endif; ?>

            <!-- REVIEWS LIST -->
            <?php if ($reviews->num_rows > 0): ?>
                <div class="space-y-3">
                    <?php while ($r = $reviews->fetch_assoc()): ?>
                        <div class="bg-gray-100 p-4 rounded-lg shadow-sm">

                            <!-- STAR DISPLAY -->
                            <div class="text-yellow-400 mb-1">
                                <?= str_repeat('★', $r['rating']) ?>
                                <?= str_repeat('☆', 5 - $r['rating']) ?>
                            </div>

                            <p class="text-gray-700">
                                <?= htmlspecialchars($r['comment']) ?>
                            </p>

                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500">No reviews yet</p>
            <?php endif; ?>

        </div>

        <!-- RIGHT -->
        <div class="bg-white p-6 rounded-2xl shadow-lg border">

            <h3 class="text-lg font-semibold mb-4">Book this Room</h3>

            <form action="booking.php" method="POST" class="space-y-4">

                <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="date" name="checkin" class="w-full border p-2 rounded" required>
                <input type="date" name="checkout" class="w-full border p-2 rounded" required>

                <input type="text" name="coupon"
                    placeholder="Coupon Code"
                    value="<?= htmlspecialchars($_GET['coupon'] ?? '') ?>"
                    class="w-full border p-2 rounded">

                <button class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
                    Book Now
                </button>

            </form>

            <a href="chat.php?room_id=<?= $room['id'] ?>&owner_id=<?= $room['owner_id'] ?>"
                class="block text-center mt-4 text-blue-500 hover:underline">
                💬 Chat with Owner
            </a>

        </div>

    </div>

</div>

<!-- ⭐ SCRIPT FIXED -->
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const stars = document.querySelectorAll("#starRating span");
        const ratingInput = document.getElementById("ratingInput");

        stars.forEach(star => {

            star.addEventListener("click", () => {
                const value = star.dataset.value;
                ratingInput.value = value;
                updateStars(value);
            });

            star.addEventListener("mouseover", () => {
                updateStars(star.dataset.value);
            });

            star.addEventListener("mouseleave", () => {
                updateStars(ratingInput.value);
            });

        });

        function updateStars(rating) {
            stars.forEach(star => {
                if (star.dataset.value <= rating) {
                    star.textContent = "★";
                    star.classList.add("text-yellow-400");
                } else {
                    star.textContent = "☆";
                    star.classList.remove("text-yellow-400");
                }
            });
        }

    });

    /* Prevent empty rating submit */
    function validateRating() {
        const rating = document.getElementById("ratingInput").value;
        if (!rating) {
            alert("Please select a rating");
            return false;
        }
        return true;
    }
</script>

<?php require_once 'includes/footer.php'; ?>