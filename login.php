<?php

session_start();

require_once "database.php";

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $password_hash = hash("sha256", $password);

    $stmt = $conn->prepare(
        "SELECT id, username
         FROM admin
         WHERE username = ? AND password = ?
         LIMIT 1"
    );

    $stmt->bind_param(
        "ss",
        $username,
        $password_hash
    );

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $admin = $result->fetch_assoc();

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header("Location: dashboard.php");
        exit;

    } else {

        $error = "Invalid username or password.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Login | Shree Transmission</title>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {

    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;

    background:
        radial-gradient(circle at top,
        #292929,
        #050505 60%);

    font-family: Arial, sans-serif;

    color: white;
}

.login-box {

    width: 400px;

    padding: 45px;

    background: rgba(20,20,20,.95);

    border: 1px solid #333;

    box-shadow:
        0 30px 80px rgba(0,0,0,.8);

}

.logo {

    text-align: center;

    margin-bottom: 35px;
}

.logo h1 {

    font-size: 25px;

    letter-spacing: 3px;
}

.logo p {

    color: #777;

    margin-top: 8px;

    font-size: 12px;

    letter-spacing: 2px;
}

.input-group {

    margin-bottom: 20px;
}

.input-group label {

    display: block;

    margin-bottom: 8px;

    color: #aaa;

    font-size: 13px;
}

.input-group input {

    width: 100%;

    padding: 14px;

    background: #0b0b0b;

    border: 1px solid #333;

    color: white;

    outline: none;
}

.input-group input:focus {

    border-color: #aaa;
}

button {

    width: 100%;

    padding: 15px;

    border: none;

    background: white;

    color: black;

    cursor: pointer;

    font-weight: bold;

    margin-top: 10px;
}

button:hover {

    background: #ddd;
}

.error {

    background: #3b1515;

    color: #ff9a9a;

    padding: 12px;

    margin-bottom: 20px;

    font-size: 13px;

}

</style>

</head>

<body>

<div class="login-box">

    <div class="logo">

        <h1>SHREE TRANSMISSION</h1>

        <p>ADMIN PANEL</p>

    </div>

    <?php if ($error): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="input-group">

            <label>Username</label>

            <input
                type="text"
                name="username"
                required
            >

        </div>

        <div class="input-group">

            <label>Password</label>

            <input
                type="password"
                name="password"
                required
            >

        </div>

        <button type="submit">
            LOGIN TO DASHBOARD
        </button>

    </form>

</div>

</body>

</html>