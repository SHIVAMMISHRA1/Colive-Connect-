<?php include 'includes/db.php'; ?>
<?php include 'includes/header.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background: #eef2ff;
    }
</style>

<!-- HERO -->
<section class="relative w-full min-h-[85vh] flex items-center justify-center bg-gradient-to-br from-indigo-700 via-blue-700 to-purple-700 overflow-hidden">

    <!-- Glow blobs -->
    <div class="absolute w-96 h-96 bg-purple-400 opacity-30 blur-3xl rounded-full top-10 left-10"></div>
    <div class="absolute w-96 h-96 bg-blue-400 opacity-30 blur-3xl rounded-full bottom-10 right-10"></div>

    <!-- CONTENT -->
    <div class="relative z-10 text-center text-white px-6 max-w-4xl">

        <h1 class="text-5xl md:text-6xl font-bold mb-4 leading-tight">
            Find Your Perfect Stay
        </h1>

        <p class="text-lg text-blue-100 mb-10">
            Premium PGs • Verified Spaces • Hassle-Free Living
        </p>

        <!-- SEARCH -->
        <form action="rooms.php"
            class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-2xl p-4 flex flex-col md:flex-row gap-3 shadow-xl">

            <input name="location" placeholder="Location"
                class="flex-1 p-3 rounded-lg bg-white/80 text-black">

            <input type="number" name="max_price"
                placeholder="Budget"
                class="flex-1 p-3 rounded-lg bg-white/80 text-black">

            <select name="type" class="flex-1 p-3 rounded-lg bg-white/80 text-black">
                <option value="">Room Type</option>
                <option value="Semi Furnished">Semi Furnished</option>
                <option value="Furnished">Furnished</option>
                <option value="Unfurnished">Unfurnished</option>
            </select>

            <button class="bg-blue-600 px-6 py-3 rounded-lg hover:bg-blue-700 text-white">
                Search
            </button>

        </form>

    </div>

    <!-- CURVED BOTTOM -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
        <svg viewBox="0 0 1440 120" class="w-full h-[100px]" preserveAspectRatio="none">
            <path fill="#ffffff" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,53.3C1120,53,1280,75,1360,85.3L1440,96V120H0Z"></path>
        </svg>
    </div>

</section>

<!-- STATS -->
<section class="bg-white py-10 px-6 border-b">

    <div class="max-w-6xl mx-auto grid grid-cols-2 md:grid-cols-4 text-center gap-6">

        <div>
            <h3 class="text-2xl font-semibold text-gray-800">500+</h3>
            <p class="text-gray-500 text-sm">Rooms Available</p>
        </div>

        <div>
            <h3 class="text-2xl font-semibold text-gray-800">200+</h3>
            <p class="text-gray-500 text-sm">Verified Owners</p>
        </div>

        <div>
            <h3 class="text-2xl font-semibold text-gray-800">1K+</h3>
            <p class="text-gray-500 text-sm">Happy Users</p>
        </div>

        <div>
            <h3 class="text-2xl font-semibold text-gray-800">4.8★</h3>
            <p class="text-gray-500 text-sm">Average Rating</p>
        </div>

    </div>

</section>

<!-- FEATURED ROOMS -->
<section class="relative z-10 px-6 py-20">

    <div class="max-w-7xl mx-auto bg-white rounded-3xl shadow-2xl p-10">

        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl font-bold text-gray-800">Featured Rooms</h2>

            <a href="rooms.php"
                class="bg-blue-600 text-white px-5 py-2 rounded-full hover:bg-blue-700">
                View All
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">

            <?php
            $res = $conn->query("
                SELECT rooms.*, 
                (SELECT image FROM room_images WHERE room_id = rooms.id LIMIT 1) as img
                FROM rooms 
                WHERE status='approved' 
                LIMIT 6
            ");

            while ($r = $res->fetch_assoc()):
                $image = $r['img'] ?: 'default.jpg';
            ?>

            <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition overflow-hidden group">

                <img src="/coliveconnect/uploads/<?= htmlspecialchars($image) ?>"
                    class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">

                <div class="p-5">
                    <h3 class="font-semibold text-lg"><?= htmlspecialchars($r['title']) ?></h3>
                    <p class="text-gray-500 text-sm"><?= htmlspecialchars($r['location']) ?></p>

                    <div class="flex justify-between items-center mt-4">
                        <span class="text-blue-600 font-bold">₹<?= $r['price'] ?>/month</span>

                        <a href="room_details.php?id=<?= $r['id'] ?>"
                            class="text-sm text-blue-600 hover:underline">
                            View Details
                        </a>
                    </div>
                </div>

            </div>

            <?php endwhile; ?>

        </div>

    </div>

</section>

<!-- WHY CHOOSE -->
<section class="relative py-28 bg-gradient-to-r from-blue-700 to-indigo-800 text-white overflow-hidden">

    <!-- TOP CURVE -->
    <div class="absolute top-0 left-0 w-full overflow-hidden leading-none rotate-180">
        <svg viewBox="0 0 1440 120" class="w-full h-[80px]" preserveAspectRatio="none">
            <path fill="#ffffffac" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,53.3C1120,53,1280,75,1360,85.3L1440,96V120H0Z"></path>
        </svg>
    </div>

    <div class="max-w-6xl mx-auto px-6 text-center relative z-10">

        <h2 class="text-3xl font-bold mb-16">
            Why Choose Colive Connect
        </h2>

        <div class="grid md:grid-cols-3 gap-10">

            <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl border border-white/20 hover:scale-105 transition">
                <h3 class="text-lg font-semibold mb-2">Verified Listings</h3>
                <p class="text-blue-100">Only trusted and verified properties</p>
            </div>

            <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl border border-white/20 hover:scale-105 transition">
                <h3 class="text-lg font-semibold mb-2">Affordable Living</h3>
                <p class="text-blue-100">Best options for every budget</p>
            </div>

            <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl border border-white/20 hover:scale-105 transition">
                <h3 class="text-lg font-semibold mb-2">Seamless Booking</h3>
                <p class="text-blue-100">Fast and secure booking experience</p>
            </div>

        </div>

    </div>

    <!-- BOTTOM CURVE -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
        <svg viewBox="0 0 1440 120" class="w-full h-[80px]" preserveAspectRatio="none">
            <path fill="#f3f4f6" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,53.3C1120,53,1280,75,1360,85.3L1440,96V120H0Z"></path>
        </svg>
    </div>

</section>

<!-- POPULAR LOCATIONS -->
<section class="py-20 bg-gray-100 px-6">

    <div class="max-w-6xl mx-auto">

        <h2 class="text-3xl font-bold mb-10 text-gray-800">Popular Locations</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            <?php
            $cities = ['Delhi', 'Mumbai', 'Pune', 'Bangalore'];
            foreach ($cities as $city):
            ?>

            <a href="rooms.php?location=<?= $city ?>"
                class="bg-white p-6 rounded-xl shadow-2xl hover:bg-[#8A96F5] hover:text-white hover:shadow-xl hover:-translate-y-1 transition text-center">
                <?= $city ?>
            </a>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<!-- CTA -->
<section class="relative py-28 bg-gradient-to-br from-indigo-700 via-blue-700 to-purple-700 text-white overflow-hidden">
    <div class="absolute top-0 left-0 w-full overflow-hidden leading-none rotate-180">
        <svg viewBox="0 0 1440 120" class="w-full h-[80px]" preserveAspectRatio="none">
            <path fill="#F3F4F6" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,53.3C1120,53,1280,75,1360,85.3L1440,96V120H0Z"></path>
        </svg>
    </div>
    <!-- Glow -->
    <div class="absolute w-96 h-96 bg-blue-400 opacity-30 blur-3xl rounded-full top-10 left-10"></div>
    <div class="absolute w-96 h-96 bg-purple-400 opacity-30 blur-3xl rounded-full bottom-10 right-10"></div>

    <div class="relative z-10 max-w-4xl mx-auto text-center px-6">

        <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-12 shadow-2xl">

            <h2 class="text-4xl font-bold mb-4">
                Ready to find your next stay?
            </h2>

            <p class="text-blue-100 mb-8">
                Discover premium living spaces across India with verified listings
            </p>

            <a href="rooms.php"
                class="inline-block bg-white text-blue-700 px-10 py-4 rounded-full font-semibold text-lg hover:bg-gray-100 transition shadow-lg">
                Browse Rooms
            </a>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>