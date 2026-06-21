<?php
require '../includes/auth.php';
require '../includes/db.php';
checkLogin();

if (!isAdmin()) die("Access Denied");

include '../admin/header.php';

$result = $conn->query("
    SELECT rooms.*,
    (SELECT image 
     FROM room_images 
     WHERE room_id = rooms.id 
     LIMIT 1) as img
    FROM rooms
    ORDER BY id DESC
");
?>

<section class="max-w-7xl mx-auto p-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row justify-between md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Room Approval</h1>
            <p class="text-gray-500">Approve or reject owner listings</p>
        </div>

        <a href="/coliveconnect/admin/dashboard.php"
           class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300">
            ← Back to Dashboard
        </a>
    </div>

    <!-- ROOMS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php while($r = $result->fetch_assoc()): ?>

            <?php
            $status = $r['status'];
            $badge = "bg-gray-100 text-gray-700";

            if ($status == 'approved') $badge = "bg-green-100 text-green-700";
            elseif ($status == 'pending') $badge = "bg-yellow-100 text-yellow-700";
            elseif ($status == 'rejected') $badge = "bg-red-100 text-red-700";
            ?>

            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">

                <!-- IMAGE -->
<?php
$image = !empty($r['img']) ? $r['img'] : 'default.jpg';
?>

<img src="/coliveconnect/uploads/<?= htmlspecialchars($image) ?>"
     onerror="this.src='/coliveconnect/uploads/default.jpg'"
     class="w-full h-48 object-cover">

                <!-- CONTENT -->
                <div class="p-5">

                    <div class="flex justify-between items-start mb-3">
                        <h3 class="text-lg font-semibold text-gray-800">
                            <?= htmlspecialchars($r['title']) ?>
                        </h3>

                        <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $badge ?>">
                            <?= ucfirst($status) ?>
                        </span>
                    </div>

                    <p class="text-gray-500 text-sm mb-2">
                        📍 <?= htmlspecialchars($r['location']) ?>
                    </p>

                    <p class="text-blue-600 font-bold mb-4">
                        ₹<?= intval($r['price']) ?>
                    </p>

                    <!-- ACTIONS -->
                    <div class="flex gap-3">

                        <?php if ($status !== 'approved'): ?>
                            <a href="approve_room.php?id=<?= $r['id'] ?>"
                               class="flex-1 text-center bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition">
                                Approve
                            </a>
                        <?php endif; ?>

                        <?php if ($status !== 'rejected'): ?>
                            <a href="reject_room.php?id=<?= $r['id'] ?>"
                               class="flex-1 text-center bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
                                Reject
                            </a>
                        <?php endif; ?>

                    </div>

                    <!-- VIEW DETAILS -->
                    <a href="/coliveconnect/room_details.php?id=<?= $r['id'] ?>"
                       class="block mt-4 text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                        View Details
                    </a>

                </div>
            </div>

        <?php endwhile; ?>

    </div>

</section>

<?php include '../includes/footer.php'; ?>