<?php

//START SESSION
session_start();
$usersFile = __DIR__ . '/users.json';
$users = [];

//LOAD USERS
if (file_exists($usersFile)) {
    $users = json_decode(file_get_contents($usersFile), true) ?? [];
}

$error = "";

//LOGIN CHECK
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    //FIND USER
    foreach ($users as $u) {
        if (($u['email'] ?? '') === $email && ($u['password'] ?? '') === $password) {
            $_SESSION['user'] = $u;
            
            //GO TO DASHBOARD
            header("Location: dashboard.php");
            exit;
        }
    }

    //WRONG LOGIN
    $error = "Invalid email or password.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login - Bom Rangsit</title>
    <link rel="stylesheet" href="styles.css?v=9999">

</head>
<body>
<div class="login-background">
    <div class="login-box">

    <img src="logo.png" class="login-logo" alt="Logo">


    <?php if ($error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php" class="register-link">Register</a>
</p>
</div>
</body>
</html>
