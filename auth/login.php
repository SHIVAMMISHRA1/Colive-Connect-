<?php 
require '../includes/db.php';
require '../includes/auth.php';

$hideNavbar = true;
require '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT id,password,role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        header("Location: /coliveconnect/");
        exit;
    }

    $error = "Invalid credentials";
}
?>

<style>
body {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    overflow: hidden;
}

.bubble {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
}
</style>

<div class="flex items-center justify-center min-h-screen text-white relative">

<!-- BUBBLES -->
<div class="bubble w-72 h-72 top-10 left-10"></div>
<div class="bubble w-96 h-96 bottom-10 right-10"></div>
<div class="bubble w-40 h-40 top-1/2 left-1/4"></div>
<div class="bubble w-24 h-24 top-20 right-20"></div>

<!-- LOGIN CARD -->
<div class="relative bg-white/10 backdrop-blur-xl p-10 rounded-3xl shadow-2xl w-full max-w-md text-center">

    <h2 class="text-4xl font-bold mb-8">Login</h2>

    <?php if (!empty($error)): ?>
        <div class="bg-red-500/30 text-red-200 p-2 rounded mb-4">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-5">

        <input name="email" placeholder="Email" required
            class="w-full p-3 rounded-lg bg-white text-black/80 outline-none">

        <div class="relative">
            <input id="password" type="password" name="password" placeholder="Password" required
                class="w-full p-3 pr-12 rounded-lg bg-white text-black/80 outline-none">

            <button type="button" onclick="togglePassword()"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-black">
                👁
            </button>
        </div>

        <button class="w-full bg-white text-blue-600 font-semibold py-3 rounded-full">
            Login
        </button>

    </form>
</div>

</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    input.type = input.type === "password" ? "text" : "password";
}
</script>

<?php include '../includes/footer.php'; ?>