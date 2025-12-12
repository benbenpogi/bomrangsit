<?php

//START SESSION
session_start();

//LOAD USERS FILE
$usersFile = __DIR__ . '/users.json';
$users = [];
if (file_exists($usersFile)) {
    $users = json_decode(file_get_contents($usersFile), true) ?? [];
}

$error = "";

//FORM SUBMIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    //CHECK EXISTING EMAIL
    foreach ($users as $u) {
        if (($u['email'] ?? '') === $email) {
            $error = "Email already registered.";
            break;
        }
    }

    //SAVE NEW USER
    if (!$error) {
        $new = [
            'id' => uniqid(),
            'email' => $email,
            'username' => $username,
            'password' => $password
        ];
        $users[] = $new;
        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

        //REDIRECT
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register - Bom Rangsit</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="login-background">

    <div class="login-box">

        <img src="logo.png" class="login-logo" alt="Logo">

        <h2>REGISTER</h2>

        <?php if ($error): ?>
            <p style="color:yellow;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" class="register-btn">Register</button>
        </form>

        <p>
            Already registered?
            <a href="login.php" class="register-link">Login</a>
        </p>

    </div>
</div>

</body>
</html>


