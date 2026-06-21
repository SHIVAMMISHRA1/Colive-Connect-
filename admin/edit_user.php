<?php
require '../includes/db.php';
require '../includes/auth.php';
checkLogin();

$id = intval($_GET['id']);

if($_POST){
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->bind_param("si",$role,$id);
    $stmt->execute();

    header("Location: users.php");
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<form method="POST">
<h3>Edit Role</h3>

<select name="role">
    <option value="customer">Customer</option>
    <option value="owner">Owner</option>
    <option value="admin">Admin</option>
</select>

<button>Update</button>
</form>