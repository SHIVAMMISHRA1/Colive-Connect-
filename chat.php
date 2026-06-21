<?php
require 'includes/db.php';
require 'includes/auth.php';
require 'includes/header.php';

checkLogin();

$user_id = $_SESSION['user_id'];
$room_id = intval($_GET['room_id']);
$owner_id = intval($_GET['owner_id']);

/* VALIDATE ROOM */
$stmt = $conn->prepare("SELECT owner_id, title FROM rooms WHERE id=?");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();

if (!$room || $room['owner_id'] != $owner_id) {
    header("Location: rooms.php");
    exit;
}

/* SEND MESSAGE */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $msg = trim($_POST['message']);

    if (!empty($msg)) {

        $stmt = $conn->prepare("
            INSERT INTO messages (sender_id, receiver_id, room_id, message)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param("iiis", $user_id, $owner_id, $room_id, $msg);
        $stmt->execute();

        header("Location: chat.php?room_id=$room_id&owner_id=$owner_id");
        exit;
    }
}

/* FETCH CHAT */
$stmt = $conn->prepare("
    SELECT * FROM messages
    WHERE room_id = ?
    AND (
        (sender_id = ? AND receiver_id = ?)
        OR
        (sender_id = ? AND receiver_id = ?)
    )
    ORDER BY id ASC
");

$stmt->bind_param(
    "iiiii",
    $room_id,
    $user_id,
    $owner_id,
    $owner_id,
    $user_id
);

$stmt->execute();
$messages = $stmt->get_result();
?>

<!-- PAGE -->
<main class="flex-1 bg-gradient-to-br from-gray-100 to-blue-50 dark:from-gray-950 dark:to-gray-900 py-10 px-4 min-h-screen">

    <div class="max-w-5xl mx-auto">

        <!-- CHAT CARD -->
        <div class="bg-white dark:bg-gray-900 rounded-3xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-800 h-[85vh] flex flex-col">

            <!-- TOP HEADER -->
            <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-700 text-white px-6 py-5 flex items-center justify-between">

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur flex items-center justify-center text-2xl">
                        👤
                    </div>

                    <div>
                        <h2 class="text-xl font-bold">
                            Property Owner
                        </h2>

                        <p class="text-blue-100 text-sm">
                            <?= htmlspecialchars($room['title']) ?>
                        </p>
                    </div>

                </div>

                <a href="room_details.php?id=<?= $room_id ?>"
                   class="bg-white/20 hover:bg-white/30 transition px-4 py-2 rounded-xl text-sm backdrop-blur">
                    View Room
                </a>

            </div>

            <!-- CHAT BODY -->
            <div id="chatBox"
                 class="flex-1 overflow-y-auto px-6 py-6 space-y-5 bg-gray-50 dark:bg-gray-950">

                <?php if ($messages->num_rows > 0): ?>

                    <?php while($m = $messages->fetch_assoc()): ?>

                        <?php if ($m['sender_id'] == $user_id): ?>

                            <!-- MY MESSAGE -->
                            <div class="flex justify-end">

                                <div class="max-w-sm">

                                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-3 rounded-3xl rounded-br-md shadow-lg">
                                        <?= nl2br(htmlspecialchars($m['message'])) ?>
                                    </div>

                                    <p class="text-xs text-gray-400 mt-1 text-right">
                                        You
                                    </p>

                                </div>

                            </div>

                        <?php else: ?>

                            <!-- OWNER MESSAGE -->
                            <div class="flex justify-start items-end gap-2">

                                <div class="w-9 h-9 rounded-full bg-gray-300 dark:bg-gray-700 flex items-center justify-center text-sm">
                                    👤
                                </div>

                                <div class="max-w-sm">

                                    <div class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 px-5 py-3 rounded-3xl rounded-bl-md shadow border border-gray-200 dark:border-gray-700">
                                        <?= nl2br(htmlspecialchars($m['message'])) ?>
                                    </div>

                                    <p class="text-xs text-gray-400 mt-1">
                                        Owner
                                    </p>

                                </div>

                            </div>

                        <?php endif; ?>

                    <?php endwhile; ?>

                <?php else: ?>

                    <!-- EMPTY CHAT -->
                    <div class="h-full flex flex-col items-center justify-center text-center text-gray-500">

                        <div class="text-7xl mb-5">
                            💬
                        </div>

                        <h3 class="text-2xl font-semibold mb-2">
                            Start Conversation
                        </h3>

                        <p class="max-w-md">
                            Ask questions about pricing, amenities, availability,
                            or anything related to the property.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

            <!-- MESSAGE INPUT -->
            <form method="POST"
                  class="p-5 bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800">

                <div class="flex items-center gap-4">

                    <input
                        type="text"
                        name="message"
                        placeholder="Type your message..."
                        required
                        autocomplete="off"
                        class="flex-1 bg-gray-100 dark:bg-gray-800 dark:text-white border border-gray-200 dark:border-gray-700 rounded-full px-6 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">

                    <button
                        class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-xl shadow-lg hover:scale-105 transition flex items-center justify-center">

                        ➤

                    </button>

                </div>

            </form>

        </div>

    </div>

</main>

<!-- AUTO SCROLL -->
<script>
const chatBox = document.getElementById("chatBox");
chatBox.scrollTop = chatBox.scrollHeight;
</script>

<?php require 'includes/footer.php'; ?>