<?php
require 'includes/db.php';
include 'includes/header.php';
?>
<?php
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!-- HERO -->
<section class="relative py-20 bg-gradient-to-br from-indigo-700 via-blue-700 to-purple-700 text-white text-center overflow-hidden">

    <div class="absolute w-96 h-96 bg-blue-400 opacity-30 blur-3xl rounded-full top-10 left-10"></div>
    <div class="absolute w-96 h-96 bg-purple-400 opacity-30 blur-3xl rounded-full bottom-10 right-10"></div>

    <div class="relative z-10 max-w-3xl mx-auto px-6">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Contact Us</h1>
        <p class="text-blue-100">
            Have questions, issues, or feedback? We're here to help.
        </p>
    </div>

</section>

<!-- CONTACT FORM -->
<section class="py-20 px-6 bg-gray-100">

    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10">

        <!-- FORM -->
        <div class="bg-white rounded-3xl shadow-2xl p-10">

            <h2 class="text-2xl font-bold mb-6">Send us a message</h2>

            <form id="contactForm" class="space-y-4">

                <input name="name" <?= !$isLoggedIn ? 'disabled' : '' ?> placeholder="Your Name"
                    class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>

                <input name="email" <?= !$isLoggedIn ? 'disabled' : '' ?> placeholder="Your Email"
                    class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>

                <select name="subject"
                    class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Topic</option>
                    <option>Booking Issue</option>
                    <option>Payment Issue</option>
                    <option>General Inquiry</option>
                </select>

                <textarea name="message" <?= !$isLoggedIn ? 'disabled' : '' ?> placeholder="Your Message"
                    class="w-full p-3 border rounded-lg h-32 focus:ring-2 focus:ring-blue-500"
                    required></textarea>
                <input type="text" name="website" style="display:none">
                <?php if ($isLoggedIn): ?>
                    <button class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
                        Send Message
                    </button>
                <?php else: ?>
                    <a href="login.php"
                        class="block w-full text-center bg-gray-400 text-white py-3 rounded-lg">
                        Login to Send Message
                    </a>
                <?php endif; ?>

            </form>

        </div>

        <!-- CONTACT INFO -->
        <div class="space-y-6">

            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
                <h3 class="font-semibold text-lg mb-2">📧 Email</h3>
                <p class="text-gray-500">support@coliveconnect.com</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
                <h3 class="font-semibold text-lg mb-2">📞 Phone</h3>
                <p class="text-gray-500">+91 9876543210</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
                <h3 class="font-semibold text-lg mb-2">📍 Location</h3>
                <p class="text-gray-500">India (Remote-first platform)</p>
            </div>

            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-6 rounded-2xl shadow-lg">
                <h3 class="font-semibold text-lg mb-2">💬 Need instant help?</h3>
                <p class="text-blue-100 text-sm mb-3">
                    Use our in-app chat to contact property owners directly.
                </p>
                <a href="rooms.php"
                    class="inline-block bg-white text-blue-600 px-4 py-2 rounded-lg text-sm font-medium">
                    Browse Rooms
                </a>
            </div>

        </div>

    </div>
</section>

<!-- FAQ -->
<section class="py-20 px-6 bg-white">

    <div class="max-w-4xl mx-auto">

        <h2 class="text-3xl font-bold text-center mb-10">Frequently Asked Questions</h2>

        <div class="space-y-4">

            <div class="bg-gray-100 p-5 rounded-xl">
                <h3 class="font-semibold">How do I book a room?</h3>
                <p class="text-gray-600 mt-2">
                    Simply browse rooms, select your dates, and proceed to booking.
                </p>
            </div>

            <div class="bg-gray-100 p-5 rounded-xl">
                <h3 class="font-semibold">Are listings verified?</h3>
                <p class="text-gray-600 mt-2">
                    Yes, all properties are reviewed before being approved.
                </p>
            </div>

            <div class="bg-gray-100 p-5 rounded-xl">
                <h3 class="font-semibold">Can I cancel my booking?</h3>
                <p class="text-gray-600 mt-2">
                    Yes, cancellation policies depend on the property.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-gradient-to-r from-indigo-700 to-blue-700 text-white text-center">

    <h2 class="text-3xl font-bold mb-4">Still have questions?</h2>
    <p class="text-blue-100 mb-6">We're always ready to help you</p>

    <a href="rooms.php"
        class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100">
        Explore Rooms
    </a>

</section>

<!-- TOAST -->
<script>
    function showToast(msg) {
        const toast = document.createElement("div");
        toast.innerText = msg;
        toast.className = "fixed bottom-5 right-5 bg-black text-white px-4 py-2 rounded-lg shadow z-50";
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    /* AJAX SUBMIT */
document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();

    fetch("contact_submit.php", {
        method: "POST",
        body: new FormData(this)
    })
    .then(res => {
        if (res.status === 401) {
            window.location.href = "login.php";
            return;
        }
        return res.json();
    })
    .then(data => {
        if (!data) return;

        if (data.status === "success") {
            showToast("Message sent successfully");
            this.reset();
        } else {
            showToast("Error: " + data.message);
        }
    })
    .catch(() => showToast("Something went wrong"));
});
</script>

<?php include 'includes/footer.php'; ?>