<?php
require '../includes/db.php';
require '../includes/auth.php';

checkLogin();
requireRole('admin');

require '../admin/header.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $discount = intval($_POST['discount']);
    $code = trim($_POST['code']);
    $expiry = $_POST['expiry'];

    if (!$title || !$discount || !$expiry) {
        $error = "Required fields missing";
    } elseif ($discount < 1 || $discount > 100) {
        $error = "Discount must be between 1 and 100";
    } else {
        $stmt = $conn->prepare("
            INSERT INTO offers(title, description, discount, code, expiry)
            VALUES (?,?,?,?,?)
        ");

        $stmt->bind_param("ssiss", $title, $desc, $discount, $code, $expiry);
        $stmt->execute();

        $success = "Offer added successfully!";
    }
}
?>

<section class="max-w-3xl mx-auto p-6">

    <!-- HEADER -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Add New Offer</h1>
        <p class="text-gray-500">Create discounts and promotional deals</p>
    </div>

    <!-- ALERTS -->
    <?php if ($success): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <!-- FORM CARD -->
    <div class="bg-white rounded-2xl shadow p-6">

        <form method="POST" class="space-y-5">

            <!-- TITLE -->
            <div>
                <label class="block mb-1 font-medium">Offer Title</label>
                <input name="title"
                       class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="e.g. Student Discount"
                       required>
            </div>

            <!-- DESCRIPTION -->
            <div>
                <label class="block mb-1 font-medium">Description</label>
                <textarea name="description"
                          class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500"
                          rows="3"
                          placeholder="Details about the offer"></textarea>
            </div>

            <!-- GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- DISCOUNT -->
                <div>
                    <label class="block mb-1 font-medium">Discount (%)</label>
                    <input type="number" name="discount"
                           class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="e.g. 20"
                           required>
                </div>

                <!-- COUPON -->
                <div>
                    <label class="block mb-1 font-medium">Coupon Code</label>
                    <input name="code"
                           class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="e.g. SAVE20">
                </div>

            </div>

            <!-- EXPIRY -->
            <div>
                <label class="block mb-1 font-medium">Expiry Date</label>
                <input type="date" name="expiry"
                       class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500"
                       required>
            </div>

            <!-- BUTTON -->
            <div class="flex justify-between items-center">

                <a href="/coliveconnect/admin/dashboard.php"
                   class="text-gray-600 hover:underline">
                    ← Back to Dashboard
                </a>

                <button
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    Add Offer
                </button>

            </div>

        </form>
    </div>

</section>

<?php include '../includes/footer.php'; ?>