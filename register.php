<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "login_db");

// Check connection
if ($conn->connect_error) {
    die("Connection Failed:" . $conn->connect_error);
}

$errors = []; // make this an array
$success = "";

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($username) || empty($mobile) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "All fields are required!";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Password and Confirm Password not match!";
    } else {
        // Insert into database
        $sql = "INSERT INTO users (username, mobile, email, password) 
                VALUES ('$username', '$mobile', '$email', '$password')";

        if ($conn->query($sql) === TRUE) {
            $success = "Registered successfully!";
        } else {
            $errors[] = "Error: " . $conn->error;
        }
    }
}

$conn->close();
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Register</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
        }

        .container {
            width: 400px;
            margin: 40px auto;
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
            padding: 10px;
            border-radius: 5px;
        }

        .success {
            background: #e7ffe6;
            color: #0a0;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Register</h2>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>

            <script>
                // 2 seconds (2000 milliseconds) delay
                setTimeout(function() {
                    // After 2 seconds redirect to login.php
                    window.location.href = "login.php";
                }, 2000);
            </script>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            <input type="text" name="mobile" placeholder="Mobile Number" value="<?= htmlspecialchars($_POST['mobile'] ?? '') ?>">
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <input type="password" name="password" placeholder="Password">
            <input type="password" name="confirm_password" placeholder="Confirm Password">
            <button type="submit" name="submit">Register</button>
        </form>
    </div>
</body>

</html>