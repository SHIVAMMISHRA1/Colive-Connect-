<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Colive Connect</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<header class="bg-white shadow-md w-full">

    <div class="w-full px-6 py-4 flex items-center">

        <!-- LEFT: BRAND -->
        <h2 class="text-2xl font-bold text-blue-600">
            Colive Connect
        </h2>

        <!-- RIGHT: NAV -->
        <nav class="ml-auto flex items-center gap-4 text-gray-700 font-medium">

            <?php if (isset($_SESSION['user_id'])): ?>

                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="/coliveconnect/admin/dashboard.php" class="hover:text-blue-600">Admin</a>

                <?php elseif ($_SESSION['role'] == 'owner'): ?>
                    <a href="/coliveconnect/owner/dashboard.php" class="hover:text-blue-600">Owner</a>

                <?php else: ?>
                    <a href="/coliveconnect/user/dashboard.php" class="hover:text-blue-600">Bookings</a>
                    <a href="/coliveconnect/offers.php" class="hover:text-blue-600">Offers</a>
                <?php endif; ?>

                <a href="/coliveconnect/auth/logout.php"
                   class="bg-red-500 text-white px-3 py-1 rounded">
                   Logout
                </a>

            <?php else: ?>

                <a href="/coliveconnect/auth/login.php" class="hover:text-blue-600">
                    Login
                </a>

                <a href="/coliveconnect/auth/register.php"
                   class="bg-blue-600 text-white px-3 py-1 rounded">
                   Register
                </a>

            <?php endif; ?>

        </nav>

    </div>

</header>

<div class="max-w-7xl mx-auto px-4 py-6">