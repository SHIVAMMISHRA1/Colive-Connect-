<?php
require '../includes/auth.php';
require '../includes/db.php';
checkLogin();

if (!isOwner()) die("Access Denied");

include '../owner/header.php';

$owner_id = $_SESSION['user_id'];

/* TOTAL ROOMS */
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM rooms WHERE owner_id=?");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$rooms = $stmt->get_result()->fetch_assoc()['total'];

/* TOTAL BOOKINGS */
$stmt = $conn->prepare("
    SELECT COUNT(*) as total 
    FROM bookings 
    JOIN rooms ON bookings.room_id = rooms.id 
    WHERE rooms.owner_id=?
");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_assoc()['total'];

/* REVENUE */
$stmt = $conn->prepare("
    SELECT SUM(final_price) as total 
    FROM bookings 
    JOIN rooms ON bookings.room_id = rooms.id 
    WHERE rooms.owner_id=?
");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$revenue = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

/* BOOKINGS PER ROOM */
$data = [];
$res = $conn->query("
    SELECT rooms.title, COUNT(bookings.id) as total
    FROM rooms
    LEFT JOIN bookings ON rooms.id = bookings.room_id
    WHERE rooms.owner_id = $owner_id
    GROUP BY rooms.id
");

while($row = $res->fetch_assoc()){
    $data[] = $row;
}
?>

<h1 class="text-3xl font-bold mb-6">Owner Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded shadow text-center">
        <h3 class="text-gray-500">My Rooms</h3>
        <h2 class="text-2xl font-bold"><?= $rooms ?></h2>
    </div>

    <div class="bg-white p-6 rounded shadow text-center">
        <h3 class="text-gray-500">Bookings</h3>
        <h2 class="text-2xl font-bold"><?= $bookings ?></h2>
    </div>

    <div class="bg-white p-6 rounded shadow text-center">
        <h3 class="text-gray-500">Revenue</h3>
        <h2 class="text-2xl font-bold text-green-600">₹<?= $revenue ?></h2>
    </div>

</div>

<div class="bg-white p-6 rounded shadow mt-6">
    <h3 class="mb-4 font-semibold">Bookings per Room</h3>
    <canvas id="ownerChart"></canvas>
</div>
<div class="flex gap-4 mb-6">

    <a href="add_rooms.php"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Room
    </a>

    <a href="my_rooms.php"
       class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Manage Rooms
    </a>
<a href="messages.php" class="bg-yellow-600 text-white px-4 py-2 rounded">
    View Messages
</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels = <?= json_encode(array_column($data,'title')) ?>;
const values = <?= json_encode(array_column($data,'total')) ?>;

new Chart(document.getElementById('ownerChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Bookings',
            data: values
        }]
    }
});
</script>

<?php include '../includes/footer.php'; ?>