<?php
session_start();
include "connectionweb.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION['admin'])) {
    header("Location: admindash.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM UserAcc WHERE username='$username' AND password='$password'";
    $result = $conn->query($query);

    if ($result->num_rows === 1) {
        $_SESSION['admin'] = $username;
        header("Location: admindash.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - G3-Company</title>
<link rel="stylesheet" href="login.css">
    <link rel="icon" href="g3con.png">

</head>
<body>

<div class="container">

    <div class="left">
        <h1>G3-Company</h1>
        <p>
            Empowering every person to achieve more.<br><br>
            Building a future where everyone has a home.
        </p>
    </div>

    <div class="right">
        <div class="login-container">
            <div class="login-box">
                <h2>LOGIN</h2>
    
                <?php if ($error): ?>
                    <div class="error"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button name="login">Login Now</button>
                    <p>Don't have an Account?. Contact the System Administration. </p>
                </form>
            </div>
        </div>
    </div>

</div>

</body>
</html>
