<?php
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Welcome <?= $user['name'] ?></h1>

<h3>Role: <?= $user['role'] ?></h3>

<?php if($user['role'] == 'admin'): ?>
    <p>Admin Panel: Manage system</p>

<?php elseif($user['role'] == 'host'): ?>
    <p>Host Panel: Manage your apartments</p>

<?php else: ?>
    <p>Tenant Panel: Browse apartments</p>
<?php endif; ?>

<br>
<a href="logout.php">Logout</a>

</body>
</html>