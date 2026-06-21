<?php
require '../includes/db.php';

$noContainer = true;
require '../includes/header.php';

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    // OPTIONAL: Prevent duplicate email
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        $error = "Email already exists";
    } else {

        $stmt = $conn->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $pass, $role);
        $stmt->execute();

        $success = true;
    }
}
?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-700 relative overflow-hidden">

    <!-- BIG CENTER GLOW (main effect like image) -->
    <div class="absolute w-[500px] h-[500px] bg-white opacity-10 rounded-full blur-3xl"></div>

    <!-- Floating bubbles -->
    <div class="absolute w-40 h-40 bg-blue-800 opacity-40 rounded-full top-10 left-10"></div>
    <div class="absolute w-32 h-32 bg-blue-900 opacity-40 rounded-full bottom-20 right-10"></div>
    <div class="absolute w-24 h-24 bg-blue-700 opacity-40 rounded-full top-1/3 right-20"></div>

    <!-- Card -->
    <form method="POST"
          class="relative backdrop-blur-lg bg-white/20 border border-white/30 shadow-2xl rounded-3xl p-10 w-full max-w-md text-white text-center">

        <h2 class="text-4xl font-light mb-8">Register</h2>

        <?php if (!empty($error)): ?>
            <p class="text-red-300 mb-4"><?= $error ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p class="text-green-300 mb-4">Registered successfully! Redirecting...</p>

            <script>
                setTimeout(() => {
                    window.location.href = "login.php";
                }, 1500);
            </script>
        <?php endif; ?>

        <!-- Name -->
        <input name="name" placeholder="Full Name" required
            class="w-full mb-4 p-3 rounded-lg bg-white/30 placeholder-white text-center focus:outline-none">

        <!-- Email -->
        <input name="email" type="email" placeholder="Email" required
            class="w-full mb-4 p-3 rounded-lg bg-white/30 placeholder-white text-center focus:outline-none">

        <!-- Password -->
        <div class="relative mb-4">
            <input id="password" type="password" name="password" placeholder="Password" required
                class="w-full p-3 rounded-lg bg-white/30 placeholder-white text-center focus:outline-none">

            <span onclick="togglePassword()"
                class="absolute right-4 top-3 cursor-pointer text-sm">👁</span>
        </div>

        <!-- Role -->
        <select name="role"
            class="w-full mb-6 p-3 rounded-lg bg-white/30 text-white text-center focus:outline-none">
            <option value="customer" class="text-black">Customer</option>
            <option value="owner" class="text-black">Owner</option>
        </select>

        <!-- Button -->
        <button
            class="bg-white text-blue-600 px-6 py-2 rounded-full font-semibold hover:bg-gray-200 transition">
            Submit
        </button>

        <!-- Login link -->
        <p class="mt-6 text-sm text-white/80">
            Already have an account?
            <a href="login.php" class="underline">Login</a>
        </p>

    </form>
</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    input.type = input.type === "password" ? "text" : "password";
}
</script>

<?php include '../includes/footer.php'; ?>