<?php
session_start();
include '../config/db.php';

if (isset($_POST['username'])) {

    $stmt = $conn->prepare(
        "SELECT password FROM admin WHERE username=?"
    );
    $stmt->bind_param("s", $_POST['username']);
    $stmt->execute();
    $stmt->bind_result($pass);

    if ($stmt->fetch() && password_verify($_POST['password'], $pass)) {
        $_SESSION['admin'] = $_POST['username'];
        header("Location: dashboard.php");
    } else {
        echo "Login failed";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | StoryHive</title>
    <style>
        * {
    box-sizing: border-box;
}
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .login-container {
            max-width: 400px;
            margin: 90px auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 22px;
            color: #222;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            transition: border 0.2s ease;
        }

        input:focus {
            outline: none;
            border-color: #0d6efd;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            border: none;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        button:hover {
            background: linear-gradient(135deg, #0b5ed7, #094db1);
            transform: translateY(-1px);
        }

        button:active {
            transform: translateY(0);
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Admin Login</h2>

    <?php if (isset($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>