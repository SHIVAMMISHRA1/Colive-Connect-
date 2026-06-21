<?php
require 'includes/db.php';
include 'includes/header.php';

$result = $conn->query("SELECT * FROM offers WHERE expiry >= CURDATE()");
?>

<!-- HERO -->
<section class="relative py-20 bg-gradient-to-br from-blue-500 via-indigo-600 to-blue-700 text-white overflow-hidden">

    <div class="absolute w-96 h-96 bg-white opacity-20 blur-3xl rounded-full top-10 left-10"></div>
    <div class="absolute w-96 h-96 bg-yellow-300 opacity-20 blur-3xl rounded-full bottom-10 right-10"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 text-center">
        <h1 class="text-4xl font-bold mb-4">🔥 Latest Offers</h1>
        <p class="text-white/80">Save more on your next stay</p>
    </div>

</section>

<!-- OFFERS -->
<section class="bg-gray-100 py-16 px-6">

<div class="max-w-7xl mx-auto">

<?php if ($result->num_rows > 0): ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">

<?php while($o = $result->fetch_assoc()): ?>

<div class="relative bg-white rounded-2xl shadow-md hover:shadow-2xl transition p-6 overflow-hidden">

    <!-- DISCOUNT BADGE -->
    <div class="absolute top-4 right-4 bg-green-500 text-white text-sm px-3 py-1 rounded-full shadow">
        <?= intval($o['discount']) ?>% OFF
    </div>

    <!-- TITLE -->
    <h3 class="text-xl font-bold mb-2"><?= htmlspecialchars($o['title']) ?></h3>

    <!-- DESCRIPTION -->
    <p class="text-gray-600 mb-4"><?= htmlspecialchars($o['description']) ?></p>

    <!-- COUPON BOX -->
    <div class="bg-gray-100 p-3 rounded-lg flex justify-between items-center mb-3">
        <span class="font-mono text-gray-800"><?= htmlspecialchars($o['code']) ?></span>

        <button onclick="copyCode('<?= $o['code'] ?>')"
            class="text-blue-600 text-sm hover:underline">
            Copy
        </button>
    </div>

    <!-- EXPIRY -->
    <p class="text-sm text-gray-500 mb-4">
        Valid till: <?= htmlspecialchars($o['expiry']) ?>
    </p>

    <!-- CTA -->
    <?php if($o['room_id']): ?>
<a href="room_details.php?id=<?= $o['room_id'] ?>&coupon=<?= urlencode($o['code']) ?>"
   class="block text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
   View Room
</a>
    <?php endif; ?>

</div>

<?php endwhile; ?>

</div>

<?php else: ?>

<!-- EMPTY STATE -->
<div class="text-center py-20">

    <h2 class="text-2xl font-semibold text-gray-600 mb-4">
        No active offers right now 😕
    </h2>

    <p class="text-gray-500 mb-6">
        Check back later for exciting discounts
    </p>

    <a href="rooms.php"
       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
       Browse Rooms
    </a>

</div>

<?php endif; ?>

</div>
</section>

<!-- COPY SCRIPT -->
<script>
function copyCode(code) {
    navigator.clipboard.writeText(code).then(() => {
        alert("Copied: " + code);
    });
}
</script>

<?php include 'includes/footer.php'; ?>