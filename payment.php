<?php
require 'includes/auth.php';
require 'includes/db.php';
require 'includes/header.php';

checkLogin();

if (!isset($_SESSION['booking_data'])) {
    header("Location: rooms.php");
    exit;
}

$data = $_SESSION['booking_data'];

/* ROOM INFO */
$stmt = $conn->prepare("SELECT title FROM rooms WHERE id=?");
$stmt->bind_param("i", $data['room_id']);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();
?>

<!-- PAGE WRAPPER -->
<main class="flex-1 py-10 px-4 bg-gray-100 dark:bg-gray-950 min-h-screen">

    <!-- PAYMENT CARD -->
    <div class="max-w-3xl mx-auto bg-white dark:bg-gray-900 p-8 rounded-3xl shadow-2xl border border-gray-200 dark:border-gray-800">

        <!-- HEADER -->
        <div class="text-center mb-8">

            <div class="w-20 h-20 mx-auto rounded-full bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center text-4xl mb-4">
                💳
            </div>

            <h2 class="text-3xl font-bold text-gray-800 dark:text-white">
                Payment Summary
            </h2>

            <p class="text-gray-500 dark:text-gray-400 mt-2">
                Review your booking details before payment
            </p>

        </div>

        <!-- ROOM INFO -->
        <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-5 mb-6">

            <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">
                <?= htmlspecialchars($room['title']) ?>
            </h3>

            <div class="grid md:grid-cols-2 gap-4 text-sm">

                <div class="bg-white dark:bg-gray-900 rounded-xl p-4 shadow-sm">
                    <p class="text-gray-500 dark:text-gray-400 mb-1">Check-in</p>
                    <p class="font-semibold text-gray-800 dark:text-white">
                        <?= htmlspecialchars($data['checkin']) ?>
                    </p>
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-xl p-4 shadow-sm">
                    <p class="text-gray-500 dark:text-gray-400 mb-1">Check-out</p>
                    <p class="font-semibold text-gray-800 dark:text-white">
                        <?= htmlspecialchars($data['checkout']) ?>
                    </p>
                </div>

            </div>

        </div>

        <!-- PRICE BREAKDOWN -->
        <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-6">

            <h4 class="text-lg font-semibold mb-5 text-gray-800 dark:text-white">
                Price Breakdown
            </h4>

            <div class="space-y-4">

                <div class="flex justify-between text-gray-700 dark:text-gray-300">
                    <span>Base Price</span>
                    <span>₹<?= number_format($data['price']) ?></span>
                </div>

                <?php if ($data['discount'] > 0): ?>

                <div class="flex justify-between text-green-600 font-medium">
                    <span>
                        Discount (<?= $data['discount'] ?>%)
                    </span>

                    <span>
                        -₹<?= number_format($data['price'] * $data['discount'] / 100) ?>
                    </span>
                </div>

                <?php endif; ?>

                <div class="border-t pt-4 flex justify-between text-xl font-bold text-gray-900 dark:text-white">
                    <span>Total Amount</span>
                    <span>₹<?= number_format($data['final_price']) ?></span>
                </div>

            </div>

        </div>

        <!-- PAYMENT METHOD -->
        <div class="mt-8">

            <h4 class="font-semibold text-lg mb-3 text-gray-800 dark:text-white">
                Select Payment Method
            </h4>

            <select class="w-full border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 dark:text-white p-4 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">

                <option>UPI</option>
                <option>Credit Card</option>
                <option>Debit Card</option>
                <option>Net Banking</option>
                <option>Wallet</option>

            </select>

        </div>

        <!-- SECURITY BADGES -->
        <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4 text-center">

            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-xl">
                <p class="text-2xl mb-1">🔒</p>
                <p class="text-xs text-gray-500">Secure Payment</p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-xl">
                <p class="text-2xl mb-1">⚡</p>
                <p class="text-xs text-gray-500">Instant Booking</p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-xl">
                <p class="text-2xl mb-1">💰</p>
                <p class="text-xs text-gray-500">Refund Support</p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-xl">
                <p class="text-2xl mb-1">✅</p>
                <p class="text-xs text-gray-500">Verified Stay</p>
            </div>

        </div>

        <!-- PAYMENT BUTTON -->
        <form id="paymentForm" action="payment_success.php" method="POST">

            <button id="payBtn"
                class="w-full mt-8 bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-4 rounded-2xl font-semibold text-lg hover:opacity-90 transition shadow-lg">

                Pay ₹<?= number_format($data['final_price']) ?>

            </button>

        </form>

        <!-- LOADER -->
        <div id="loader"
            class="hidden mt-6 text-center text-blue-600 dark:text-blue-400 font-medium">

            <div class="animate-spin inline-block w-6 h-6 border-4 border-blue-600 border-t-transparent rounded-full mb-2"></div>

            <p>Processing payment...</p>

        </div>

    </div>

</main>

<!-- JS -->
<script>
const form = document.getElementById("paymentForm");
const loader = document.getElementById("loader");
const btn = document.getElementById("payBtn");

form.addEventListener("submit", function(e) {

    e.preventDefault();

    btn.disabled = true;
    btn.innerHTML = "Processing...";

    loader.classList.remove("hidden");

    setTimeout(() => {
        form.submit();
    }, 1800);

});
</script>

<?php include 'includes/footer.php'; ?>