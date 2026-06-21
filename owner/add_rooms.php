<?php
require '../includes/auth.php';
require '../includes/db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

checkLogin();
requireRole('owner');

/* CSRF TOKEN */
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* CSRF CHECK */
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        die("Invalid CSRF token");
    }

    $title = trim($_POST['title']);
    $location = trim($_POST['location']);
    $price = floatval($_POST['price']);
    $desc = trim($_POST['description']);
    $type = $_POST['type'];

    /* VALIDATION */
    if (!$title || !$location || !$price || !$type) {
        $errors[] = "All fields are required";
    }

    if ($price <= 0) {
        $errors[] = "Invalid price";
    }

    $allowedTypes = ['furnished', 'semi', 'unfurnished'];
    if (!in_array($type, $allowedTypes)) {
        $errors[] = "Invalid room type";
    }

    if (empty($errors)) {

        $owner_id = $_SESSION['user_id'];

        /* START TRANSACTION */
        $conn->begin_transaction();

        try {

            /* INSERT ROOM */
            $stmt = $conn->prepare("
                INSERT INTO rooms 
                (owner_id, title, location, price, description, type, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'pending')
            ");

            $stmt->bind_param("issdss",
                $owner_id,
                $title,
                $location,
                $price,
                $desc,
                $type
            );

            $stmt->execute();
            $room_id = $stmt->insert_id;

            /* AMENITIES (RELATIONAL) */
            if (!empty($_POST['amenities'])) {

                foreach ($_POST['amenities'] as $amenity) {

                    $stmt = $conn->prepare("SELECT id FROM amenities WHERE name=?");
                    $stmt->bind_param("s", $amenity);
                    $stmt->execute();
                    $res = $stmt->get_result()->fetch_assoc();

                    if ($res) {
                        $aid = $res['id'];

                        $stmt2 = $conn->prepare("
                            INSERT INTO room_amenities (room_id, amenity_id) 
                            VALUES (?,?)
                        ");
                        $stmt2->bind_param("ii", $room_id, $aid);
                        $stmt2->execute();
                    }
                }
            }

            /* IMAGE UPLOAD */
            $allowedMime = ['image/jpeg', 'image/png', 'image/jpg'];

            if (!empty($_FILES['images']['name'][0])) {

                foreach ($_FILES['images']['tmp_name'] as $k => $tmp) {

                    if ($_FILES['images']['error'][$k] === 0) {

                        $fileType = mime_content_type($tmp);

                        if (!in_array($fileType, $allowedMime)) {
                            continue;
                        }

                        if ($_FILES['images']['size'][$k] > 2 * 1024 * 1024) {
                            continue;
                        }

                        $fileName = uniqid() . ".jpg";
                        $destination = "../uploads/" . $fileName;

                        if (move_uploaded_file($tmp, $destination)) {

                            $img = $conn->prepare("
                                INSERT INTO room_images (room_id, image) 
                                VALUES (?,?)
                            ");
                            $img->bind_param("is", $room_id, $fileName);
                            $img->execute();
                        }
                    }
                }
            }

            /* COMMIT */
            $conn->commit();
            $success = "Room submitted for approval";

        } catch (Exception $e) {
    $conn->rollback();
    die("ERROR: " . $e->getMessage());
}
    }
}
?>

<?php include '../owner/header.php'; ?>

<h1 class="text-3xl font-bold mb-6">Add Room</h1>

<?php if (!empty($errors)): ?>
<div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
    <?php foreach ($errors as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($success): ?>
<div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
    <?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded-lg shadow max-w-2xl">

<input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

<input name="title" placeholder="Title" class="w-full p-3 border rounded mb-4" required>

<input name="location" placeholder="Location"
       class="w-full p-3 border rounded mb-4" required>

<input name="price" type="number" step="0.01" placeholder="Price"
       class="w-full p-3 border rounded mb-4" required>

<textarea name="description" placeholder="Description"
          class="w-full p-3 border rounded mb-4"></textarea>

<select name="type" class="w-full p-3 border rounded mb-4" required>
  <option value="">Select Type</option>
  <option value="furnished">Furnished</option>
  <option value="semi">Semi Furnished</option>
  <option value="unfurnished">Unfurnished</option>
</select>

<div class="mb-4">
<label class="font-semibold">Amenities</label><br>
<label><input type="checkbox" name="amenities[]" value="wifi"> WiFi</label>
<label class="ml-4"><input type="checkbox" name="amenities[]" value="ac"> AC</label>
<label class="ml-4"><input type="checkbox" name="amenities[]" value="food"> Food</label>
</div>

<input type="file" name="images[]" multiple class="mb-4">

<button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
    Add Room
</button>

</form>

<?php include '../includes/footer.php'; ?>