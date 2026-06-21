<?php
require '../includes/auth.php';
require '../includes/db.php';

checkLogin();
requireRole('admin');

require '../admin/header.php';

/* KPI */
$users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$rooms = $conn->query("SELECT COUNT(*) as c FROM rooms")->fetch_assoc()['c'];
$bookings = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];

/* MONTHLY BOOKINGS */
$data = array_fill(1, 12, 0);

$res = $conn->query("
    SELECT MONTH(created_at) as m, COUNT(*) as total 
    FROM bookings 
    GROUP BY m
");

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $data[(int)$row['m']] = (int)$row['total'];
    }
}
?>

<!-- PAGE WRAPPER -->
<div class="min-h-screen bg-gray-100">

    <!-- CONTENT -->
    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- HEADER -->
        <div class="mb-10">
            <h1 class="text-4xl font-bold text-gray-800">
                Admin Dashboard
            </h1>

            <p class="text-gray-500 mt-2">
                Overview of platform analytics and activity
            </p>
        </div>

        <!-- KPI CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

            <!-- USERS -->
            <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
                <p class="text-gray-500 text-sm mb-2">Total Users</p>

                <h2 class="text-4xl font-bold text-blue-600">
                    <?= $users ?>
                </h2>
            </div>

            <!-- ROOMS -->
            <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
                <p class="text-gray-500 text-sm mb-2">Total Rooms</p>

                <h2 class="text-4xl font-bold text-green-600">
                    <?= $rooms ?>
                </h2>
            </div>

            <!-- BOOKINGS -->
            <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
                <p class="text-gray-500 text-sm mb-2">Total Bookings</p>

                <h2 class="text-4xl font-bold text-purple-600">
                    <?= $bookings ?>
                </h2>
            </div>

        </div>

        <!-- CHART -->
        <div class="bg-white rounded-2xl shadow-md p-6">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Monthly Bookings
                </h2>

                <span class="text-sm text-gray-400">
                    Current Year
                </span>
            </div>

            <!-- FIXED HEIGHT -->
            <div class="h-[400px]">
                <canvas id="bookingChart"></canvas>
            </div>

        </div>

    </div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('bookingChart'), {
    type: 'bar',

    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],

        datasets: [{
            label: 'Bookings',

            data: <?= json_encode(array_values($data)) ?>,

            borderRadius: 10,
            borderSkipped: false
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: true
            }
        },

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>