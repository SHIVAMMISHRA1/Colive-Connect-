<?php
require '../includes/auth.php';
require '../includes/db.php';

checkLogin();

if (!isAdmin()) denyAccess();

require '../admin/header.php';

$result = $conn->query("SELECT * FROM users");
?>

<!-- PAGE WRAPPER -->
<div class="min-h-screen bg-gray-100 flex flex-col">

    <!-- MAIN CONTENT -->
    <main class="flex-grow">

        <section class="max-w-7xl mx-auto p-6">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row justify-between md:items-center mb-6 gap-4">

                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Manage Users
                    </h1>

                    <p class="text-gray-500">
                        View and control all platform users
                    </p>
                </div>

                <a href="/coliveconnect/admin/dashboard.php"
                   class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    ← Back to Dashboard
                </a>

            </div>

            <!-- TABLE CARD -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">

                <div class="overflow-x-auto">

                    <table class="min-w-full text-sm text-left">

                        <!-- TABLE HEAD -->
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">

                            <tr>
                                <th class="px-6 py-4">ID</th>
                                <th class="px-6 py-4">Name</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Role</th>
                                <th class="px-6 py-4 text-center">Actions</th>
                            </tr>

                        </thead>

                        <!-- TABLE BODY -->
                        <tbody class="divide-y divide-gray-100 bg-white">

                        <?php while($u = $result->fetch_assoc()): ?>

                            <?php
                            $role = $u['role'];

                            $badge = "bg-gray-100 text-gray-700";

                            if ($role == 'admin') {
                                $badge = "bg-purple-100 text-purple-700";
                            } elseif ($role == 'owner') {
                                $badge = "bg-blue-100 text-blue-700";
                            } elseif ($role == 'customer') {
                                $badge = "bg-green-100 text-green-700";
                            }
                            ?>

                            <tr class="hover:bg-gray-50 transition">

                                <!-- ID -->
                                <td class="px-6 py-4 font-semibold text-gray-700">
                                    #<?= $u['id'] ?>
                                </td>

                                <!-- NAME -->
                                <td class="px-6 py-4">
                                    <?= htmlspecialchars($u['name']) ?>
                                </td>

                                <!-- EMAIL -->
                                <td class="px-6 py-4 text-gray-600">
                                    <?= htmlspecialchars($u['email']) ?>
                                </td>

                                <!-- ROLE -->
                                <td class="px-6 py-4">

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $badge ?>">
                                        <?= ucfirst($role) ?>
                                    </span>

                                </td>

                                <!-- ACTIONS -->
                                <td class="px-6 py-4 text-center">

                                    <div class="flex justify-center gap-2">

                                        <a href="edit_user.php?id=<?= $u['id'] ?>"
                                           class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-600 transition">
                                            Edit
                                        </a>

                                        <a href="delete_user.php?id=<?= $u['id'] ?>"
                                           onclick="return confirm('Delete this user?')"
                                           class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-600 transition">
                                            Delete
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</div>

<?php include '../includes/footer.php'; ?>