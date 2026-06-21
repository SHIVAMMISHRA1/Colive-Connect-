<?php
require 'includes/header.php';
?>

<div class="flex items-center justify-center min-h-screen bg-gray-100 dark:bg-gray-900">

    <div class="bg-white dark:bg-gray-800 p-10 rounded-2xl shadow-xl text-center max-w-md">

        <!-- ✔ Animated Check -->
        <div class="flex justify-center mb-6">
            <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center animate-bounce">
                <span class="text-4xl text-green-600">✔</span>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">
            Payment Successful
        </h2>

        <p class="text-gray-600 dark:text-gray-300 mb-6">
            Your booking has been confirmed successfully.
        </p>

        <!-- ACTION BUTTONS -->
        <div class="flex gap-3 justify-center">

            <a href="user/dashboard.php"
               class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                View Bookings
            </a>

            <a href="rooms.php"
               class="bg-gray-200 dark:bg-gray-700 px-5 py-2 rounded-lg">
                Explore More
            </a>

        </div>

    </div>

</div>

<?php require 'includes/footer.php'; ?>