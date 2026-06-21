<?php 
require 'includes/db.php';
include 'includes/header.php';

/* INPUTS */
$location = $_GET['location'] ?? '';
$min = isset($_GET['min_price']) ? intval($_GET['min_price']) : 0;
$max = isset($_GET['max_price']) ? intval($_GET['max_price']) : 100000;
$type = $_GET['type'] ?? '';
$sort = $_GET['sort'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));

$limit = 6;
$offset = ($page - 1) * $limit;

/* BASE QUERY */
$sql = "FROM rooms WHERE status='approved'";
$params = [];
$types = "";

/* PRICE FILTER */
$sql .= " AND price BETWEEN ? AND ?";
$params[] = $min;
$params[] = $max;
$types .= "ii";

/* FILTER: LOCATION */
if (!empty($location)) {
    $sql .= " AND location LIKE ?";
    $params[] = "%$location%";
    $types .= "s";
}
/* FILTER: ROOM TYPE */
if (!empty($type)) {
    $sql .= " AND type = ?";
    $params[] = $type;
    $types .= "s";
}
/* COUNT QUERY (FOR PAGINATION) */
$countStmt = $conn->prepare("SELECT COUNT(*) as total " . $sql);
$countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalRows = $countStmt->get_result()->fetch_assoc()['total'];

$totalPages = ceil($totalRows / $limit);

/* MAIN QUERY */
$query = "SELECT rooms.*, 
          (SELECT image FROM room_images WHERE room_id = rooms.id LIMIT 1) as img 
          " . $sql;

/* SORTING */
if ($sort === 'low') {
    $query .= " ORDER BY price ASC";
} elseif ($sort === 'high') {
    $query .= " ORDER BY price DESC";
}

/* PAGINATION */
$query .= " LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<section class="relative py-20 bg-gradient-to-br from-indigo-700 via-blue-700 to-purple-700 text-white overflow-hidden">

    <div class="absolute w-96 h-96 bg-blue-400 opacity-30 blur-3xl rounded-full top-10 left-10"></div>
    <div class="absolute w-96 h-96 bg-purple-400 opacity-30 blur-3xl rounded-full bottom-10 right-10"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 text-center">

        <h1 class="text-4xl font-bold mb-4">Explore Rooms</h1>
        <p class="text-blue-100">Find verified spaces that match your lifestyle</p>

    </div>


</section>

<!-- 🔍 FILTER BAR -->
<section class="bg-gray-100 py-10 px-6">

<div class="max-w-6xl mx-auto -mt-16">

<form method="GET"
    class="bg-white/70 backdrop-blur-lg border border-white/30 shadow-xl rounded-2xl p-5 grid md:grid-cols-5 gap-4">

    <input type="text" name="location" placeholder="Location"
        value="<?= htmlspecialchars($location) ?>"
        class="p-3 rounded-lg border focus:ring-2 focus:ring-blue-500">

    <input type="number" name="min_price" placeholder="Min Price"
        value="<?= htmlspecialchars($min) ?>"
        class="p-3 rounded-lg border">

    <input type="number" name="max_price" placeholder="Max Price"
        value="<?= htmlspecialchars($max) ?>"
        class="p-3 rounded-lg border">

    <select name="sort" class="p-3 rounded-lg border">
        <option value="">Sort</option>
        <option value="low" <?= $sort=='low'?'selected':'' ?>>Low → High</option>
        <option value="high" <?= $sort=='high'?'selected':'' ?>>High → Low</option>
    </select>

    <button class="bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Apply
    </button>

</form>

</div>
</section>

<!-- 🏠 ROOMS GRID -->
<section class="py-16 px-6 bg-gray-100">

<div class="max-w-7xl mx-auto">

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">

<?php if ($result->num_rows > 0): ?>
<?php while($row = $result->fetch_assoc()): ?>

<div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition overflow-hidden group">

    <!-- IMAGE -->
    <div class="relative overflow-hidden">
        <?php $image = $row['img'] ?: 'default.jpg'; ?>

        <img src="/coliveconnect/uploads/<?= htmlspecialchars($image) ?>"
             class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">

        <span class="absolute top-3 right-3 bg-white px-3 py-1 rounded-full text-sm shadow">
            ₹<?= intval($row['price']) ?>/mo
        </span>
    </div>

    <!-- CONTENT -->
    <div class="p-5">

        <h3 class="font-semibold text-lg"><?= htmlspecialchars($row['title']) ?></h3>
        <p class="text-gray-500 text-sm"><?= htmlspecialchars($row['location']) ?></p>

        <div class="flex justify-between items-center mt-4">

            <a href="room_details.php?id=<?= $row['id'] ?>"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
               View Details
            </a>

            <button onclick="saveRoom(<?= $row['id'] ?>)"
                class="text-red-500 text-xl hover:scale-110 transition">
                ❤️
            </button>

        </div>

    </div>

</div>

<?php endwhile; ?>
<?php else: ?>

<p class="col-span-3 text-center text-gray-500">No rooms found</p>

<?php endif; ?>

</div>
</div>
</section>

<!-- 📄 PAGINATION -->
<section class="pb-16 bg-gray-100">

<div class="text-center space-x-2">

<?php for ($i = 1; $i <= $totalPages; $i++): ?>

<a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
   class="inline-block px-4 py-2 rounded-full border 
   <?= $i==$page ? 'bg-blue-600 text-white' : 'bg-white hover:bg-gray-200' ?>">
   <?= $i ?>
</a>

<?php endfor; ?>

</div>

</section>

<?php include 'includes/footer.php'; ?>