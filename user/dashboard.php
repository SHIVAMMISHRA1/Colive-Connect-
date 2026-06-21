<?php
require '../includes/auth.php';
require '../includes/db.php';

checkLogin();
requireRole('customer');

include '../includes/header.php';

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT
        bookings.id,
        bookings.room_id,
        bookings.check_in,
        bookings.check_out,
        bookings.status,
        bookings.final_price,
        rooms.title,
        rooms.location,
        (SELECT image FROM room_images WHERE room_id = rooms.id LIMIT 1) as img
    FROM bookings
    JOIN rooms ON bookings.room_id = rooms.id
    WHERE bookings.user_id = ?
    ORDER BY bookings.id DESC
");

$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- HERO -->
<section class="relative py-20 bg-gradient-to-br from-blue-500 via-indigo-600 to-blue-700 text-white overflow-hidden">

    <div class="absolute w-96 h-96 bg-blue-400 opacity-30 blur-3xl rounded-full top-10 left-10"></div>
    <div class="absolute w-96 h-96 bg-purple-400 opacity-30 blur-3xl rounded-full bottom-10 right-10"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 text-center">
        <h1 class="text-4xl font-bold mb-3">My Bookings</h1>
        <p class="text-blue-100">Manage your stays and reservations</p>
    </div>

</section>

<!-- BOOKINGS -->
<section class="bg-gray-100 py-16 px-6">

<div class="max-w-6xl mx-auto space-y-6">

<?php if ($result->num_rows > 0): ?>

<?php while ($row = $result->fetch_assoc()): ?>

<?php
$status = $row['status'] ?? 'confirmed';
$statusColor = match($status) {
    'confirmed' => 'bg-green-100 text-green-600',
    'pending' => 'bg-yellow-100 text-yellow-600',
    'cancelled' => 'bg-red-100 text-red-600',
    default => 'bg-gray-100 text-gray-600'
};
?>

<div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition flex flex-col md:flex-row overflow-hidden">

    <!-- IMAGE -->
    <?php $image = $row['img'] ?: 'default.jpg'; ?>
    <img src="/coliveconnect/uploads/<?= htmlspecialchars($image) ?>"
         class="w-full md:w-64 h-48 object-cover">

    <!-- CONTENT -->
    <div class="p-5 flex-1 flex flex-col justify-between">

        <div>
            <h3 class="text-xl font-semibold"><?= htmlspecialchars($row['title']) ?></h3>
            <p class="text-gray-500 text-sm mb-2"><?= htmlspecialchars($row['location']) ?></p>

            <div class="flex flex-wrap gap-4 text-sm text-gray-600 mt-2">
                <span>📅 <?= $row['check_in'] ?> → <?= $row['check_out'] ?></span>
                <span>💰 ₹<?= intval($row['final_price']) ?></span>
            </div>

            <span class="inline-block mt-3 px-3 py-1 rounded-full text-xs font-semibold <?= $statusColor ?>">
                <?= ucfirst($status) ?>
            </span>
        </div>

        <!-- ACTIONS -->
        <?php if ($status !== 'cancelled'): ?>
        <div class="mt-4 flex gap-3 flex-wrap">

            <!-- CANCEL -->
            <form method="POST" action="cancel_booking.php">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <button onclick="return confirm('Cancel booking?')"
                    class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition text-sm">
                    Cancel
                </button>
            </form>

            <!-- RESCHEDULE -->
            <a href="reschedule_booking.php?id=<?= $row['id'] ?>"
               class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition text-sm">
               Reschedule
            </a>

        </div>
        <?php endif; ?>

    </div>

</div>

<?php endwhile; ?>

<?php else: ?>

<!-- EMPTY STATE -->
<div class="text-center py-20">

    <h2 class="text-2xl font-semibold text-gray-600 mb-4">
        No bookings yet 😕
    </h2>

    <p class="text-gray-500 mb-6">
        Start exploring rooms and book your first stay
    </p>

    <a href="../rooms.php"
       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
       Browse Rooms
    </a>

</div>

<?php endif; ?>

</div>
</section>

<?php include '../includes/footer.php'; ?>