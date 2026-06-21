<?php
require 'includes/db.php';
include 'includes/header.php';

/* FEATURED ROOMS */
$featured = $conn->query("
    SELECT rooms.*, 
    (SELECT image FROM room_images WHERE room_id = rooms.id LIMIT 1) as img,
    (SELECT AVG(rating) FROM reviews WHERE room_id = rooms.id) as rating,
    (SELECT COUNT(*) FROM reviews WHERE room_id = rooms.id) as total_reviews
    FROM rooms
    WHERE status='approved'
    ORDER BY rating DESC, RAND()
    LIMIT 8
");
?>

<!-- HERO -->
<section class="relative py-24 text-center text-white overflow-hidden
bg-gradient-to-br from-indigo-700 via-blue-700 to-purple-800">

    <div class="absolute w-96 h-96 bg-white/10 blur-3xl rounded-full top-10 left-10"></div>
    <div class="absolute w-96 h-96 bg-purple-300/20 blur-3xl rounded-full bottom-10 right-10"></div>

    <div class="relative z-10 max-w-3xl mx-auto px-6">
        <h1 class="text-5xl font-bold mb-4">About Colive Connect</h1>
        <p class="text-lg text-blue-100">
            Find verified co-living spaces with ease. Transparent pricing, real reviews, and seamless booking.
        </p>
    </div>

</section>

<!-- ABOUT -->
<section class="py-20 px-6 bg-gray-100">
<div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">

    <div>
        <h2 class="text-3xl font-bold mb-4">Who We Are</h2>
        <p class="text-gray-700 leading-relaxed">
            Colive Connect helps you discover trusted PGs and co-living spaces without stress.
            Every listing is verified to ensure quality and safety.
        </p>

        <h3 class="text-xl font-semibold mt-6 mb-2">Our Mission</h3>
        <p class="text-gray-600">
            To simplify accommodation search through transparency, verified listings, and seamless digital experience.
        </p>
    </div>

    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267"
         class="rounded-2xl shadow-xl hover:scale-105 transition duration-500">

</div>
</section>

<!-- 🔥 FEATURED / AIRBNB STYLE GRID -->
<section class="py-20 px-6 bg-white">

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-10">
        <h2 class="text-2xl font-bold">Discover amazing stays</h2>
        <a href="rooms.php" class="text-blue-600 hover:underline">
            Explore all →
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">

    <?php while($r = $featured->fetch_assoc()): ?>
    <div class="group cursor-pointer">

        <!-- IMAGE -->
        <div class="relative overflow-hidden rounded-2xl shadow-md">

            <img src="/coliveconnect/uploads/<?= htmlspecialchars($r['img'] ?: 'default.jpg') ?>"
                class="w-full h-60 object-cover group-hover:scale-110 transition duration-500">

            <!-- BADGE -->
            <?php if ($r['rating'] >= 4.5): ?>
            <span class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full text-xs shadow">
                Guest favourite
            </span>
            <?php endif; ?>

            <!-- PRICE -->
            <span class="absolute bottom-3 right-3 bg-black/70 text-white px-3 py-1 rounded-full text-sm">
                ₹<?= intval($r['price']) ?>/mo
            </span>

        </div>

        <!-- CONTENT -->
        <div class="mt-3">

            <div class="flex justify-between items-center">
                <h3 class="font-semibold text-sm">
                    <?= htmlspecialchars($r['title']) ?>
                </h3>

                <span class="text-sm font-medium">
                    ⭐ <?= $r['rating'] ? round($r['rating'],1) : 'New' ?>
                </span>
            </div>

            <p class="text-gray-500 text-sm">
                <?= htmlspecialchars($r['location']) ?>
            </p>

            <?php if ($r['total_reviews'] > 0): ?>
            <p class="text-gray-400 text-xs">
                <?= $r['total_reviews'] ?> reviews
            </p>
            <?php endif; ?>

        </div>

    </div>
    <?php endwhile; ?>

    </div>

</div>
</section>

<!-- TESTIMONIALS -->
<section class="bg-gray-100 py-20 px-6">
<div class="max-w-6xl mx-auto text-center">

<h2 class="text-3xl font-bold mb-12">What Users Say</h2>

<div class="grid md:grid-cols-3 gap-8">

<div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
    <p class="text-gray-600 italic">“Super smooth booking experience!”</p>
    <h4 class="mt-4 font-semibold">– Rahul</h4>
</div>

<div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
    <p class="text-gray-600 italic">“Verified listings saved me time.”</p>
    <h4 class="mt-4 font-semibold">– Priya</h4>
</div>

<div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
    <p class="text-gray-600 italic">“Clean UI and great rooms!”</p>
    <h4 class="mt-4 font-semibold">– Arjun</h4>
</div>

</div>
</div>
</section>

<!-- FAQ (ACCORDION) -->
<section class="py-20 px-6 bg-white">
<div class="max-w-4xl mx-auto">

<h2 class="text-3xl font-bold text-center mb-10">FAQs</h2>

<div class="space-y-4">

<?php
$faqs = [
    ["How do I book a room?", "Browse rooms, select dates, and confirm booking."],
    ["Are rooms verified?", "Yes, all rooms go through an approval process."],
    ["Can I cancel bookings?", "Yes, from your dashboard before check-in."],
];

foreach ($faqs as $faq): ?>
<div class="bg-gray-100 transition-colors duration-500 ease-in-out hover:text-blue-800 rounded-xl overflow-hidden">
    <button class="w-full text-left p-4 font-semibold faq-btn">
        <?= $faq[0] ?>
    </button>
    <div class="hidden transition-colors duration-500 ease-in-out hover:text-blue-800 px-4 pb-4 text-gray-600 faq-content">
        <?= $faq[1] ?>
    </div>
</div>
<?php endforeach; ?>

</div>
</div>
</section>

<!-- POLICIES -->
<section class="bg-gray-100 py-20 px-6">
<div class="max-w-5xl mx-auto">

<h2 class="text-3xl font-bold mb-10 text-center">Policies</h2>

<div class="grid md:grid-cols-3 gap-6 text-gray-700">

<div class="bg-white p-6 rounded-xl shadow-xl">
    <h3 class="font-bold transition-colors duration-500 ease-in-out hover:text-blue-800 mb-2">Refund Policy</h3>
    <p>Refunds depend on cancellation timing.</p>
</div>

<div class="bg-white p-6 rounded-xl shadow-xl">
    <h3 class="font-bold transition-colors duration-500 ease-in-out hover:text-blue-800 mb-2">Cancellation</h3>
    <p>Cancel bookings before check-in via dashboard.</p>
</div>

<div class="bg-white p-6 rounded-xl shadow-xl">
    <h3 class="font-bold transition-colors duration-500 ease-in-out hover:text-blue-800 mb-2">Privacy</h3>
    <p>Your data is safe and never shared.</p>
</div>

</div>
</div>
</section>

<!-- CTA -->
<section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white text-center py-20">
    <h2 class="text-4xl font-bold mb-10">Ready to find your stay?</h2>
    <a href="rooms.php"
       class="bg-white text-blue-600 px-8 py-3 rounded-xl font-semibold hover:scale-105 transition">
       Explore Rooms
    </a>
</section>

<!-- FAQ SCRIPT -->
<script>
document.querySelectorAll(".faq-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const content = btn.nextElementSibling;
        content.classList.toggle("hidden");
    });
});
</script>

<?php include 'includes/footer.php'; ?>