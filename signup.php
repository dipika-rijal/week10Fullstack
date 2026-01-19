<?php
require 'db.php';
$errors = [];
if ($_POST) {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (!$email) $errors[] = 'Invalid email.';
    if (strlen($password) < 8) $errors[] = 'Password too short.';
    if ($password !== $confirm_password) $errors[] = 'Passwords do not match.';  // ✅ FIXED POSITION
    
    // CHECK IF EMAIL EXISTS
    if (empty($errors)) {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'Email already registered.';
        }
    }
    
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->execute([$email, $hashed]);
        header('Location: login.php?msg=Registered');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Signup</title></head>
<body>
    <form method="POST">
        Email: <input type="email" name="email" placeholder="new@gmail.com" required><br>

        Password: <input type="password" name="password" required minlength="8"><br>
        Retype Password: <input type="password" name="confirm_password" required minlength="8"><br>
        <button type="submit">Signup</button>
    </form>
    <?php if ($errors) echo '<ul>' . implode('', array_map(fn($e) => "<li style='color:red'>$e</li>", $errors)) . '</ul>'; ?>
    <p><a href="login.php">Login</a></p>
</body>
</html>
