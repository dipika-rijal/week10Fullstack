<?php
require 'session.php';
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_POST['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
<h2>Dashboard - Secure Area</h2>
<p>Welcome, <?php echo htmlspecialchars($user['email']); ?>!</p>
<p>Session ID: <?php echo session_id(); ?></p>

<form method="POST">
    <input type="submit" name="logout" value="Logout">
</form>
</body>
</html>
