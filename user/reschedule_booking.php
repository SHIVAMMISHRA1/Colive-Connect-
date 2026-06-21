<?php
require '../includes/auth.php';
require '../includes/db.php';

checkLogin();
requireRole('customer');

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);

/* CSRF */
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

/* FETCH BOOKING */
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id=? AND user_id=?");
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    die('Booking not found');
}

$error = "";

/* HANDLE POST */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        $error = "Invalid CSRF token";
    } else {

        $check_in = $_POST['check_in'];
        $check_out = $_POST['check_out'];

        if ($check_out <= $check_in) {
            $error = "Check-out must be after check-in";
        } elseif ($booking['status'] === 'cancelled') {
            $error = "Cannot reschedule a cancelled booking";
        } else {

            $stmt = $conn->prepare("
                UPDATE bookings 
                SET check_in=?, check_out=?, status='pending' 
                WHERE id=? AND user_id=?
            ");

            $stmt->bind_param('ssii', $check_in, $check_out, $id, $user_id);
            $stmt->execute();

            header('Location: dashboard.php?updated=1');
            exit;
        }
    }
}

include '../includes/header.php';
?>

<!-- HERO -->
<section class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white py-12">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h1 class="text-3xl font-bold">Reschedule Booking</h1>
        <p class="text-blue-100 mt-2">Modify your booking dates easily</p>
    </div>
</section>

<!-- FORM -->
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-10 px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6">

        <h2 class="text-xl font-semibold mb-4 text-center text-gray-700">
            Update Dates
        </h2>

        <!-- ERROR -->
        <?php if (!empty($error)): ?>
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4 text-sm">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">

            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

            <!-- CHECK IN -->
            <div>
                <label class="text-sm text-gray-600">Check-in</label>
                <input type="date" name="check_in"
                    value="<?= htmlspecialchars($booking['check_in']) ?>"
                    class="w-full border p-3 rounded-lg mt-1 focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <!-- CHECK OUT -->
            <div>
                <label class="text-sm text-gray-600">Check-out</label>
                <input type="date" name="check_out"
                    value="<?= htmlspecialchars($booking['check_out']) ?>"
                    class="w-full border p-3 rounded-lg mt-1 focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <!-- ACTIONS -->
            <div class="flex gap-3 pt-2">

                <button
                    class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">
                    Update Booking
                </button>

                <a href="dashboard.php"
                    class="w-full text-center bg-gray-200 py-3 rounded-lg hover:bg-gray-300">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<?php include '../includes/footer.php'; ?>