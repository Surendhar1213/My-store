<?php
session_start();

// DB connect
$conn = new mysqli("localhost", "root", "", "login_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username == "" || $password == "") {
        $error = "Please fill both fields!";
    } else {
        // username and password check
        $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // session create
            $_SESSION['username'] = $row['username'];

            // redirect to home page
            header("Location: home.php");
            exit;
        } else {
            $error = "Invalid username or password!";
        }
    }
}

$conn->close();
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
        }

        .container {
            width: 350px;
            margin: 70px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        input,
        button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #4CAF50;
            color: #fff;
            cursor: pointer;
        }

        button:hover {
            background: #45a049;
        }

        .error {
            background: #ffe6e6;
            color: #d00;
            padding: 8px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Login</h2>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="username" placeholder="Username/email">
            <input type="password" name="password" placeholder="Password">
            <button type="submit" name="login">Login</button>
        </form>

        <p style="text-align:center;">
            Don’t have account? <a href="register.php">Register</a>
        </p>
    </div>
</body>

</html>