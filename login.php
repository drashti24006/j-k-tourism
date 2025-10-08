<?php
session_start();
require 'connection.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Check if user exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 0) {
            // User does not exist, insert
            $stmt_insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt_insert->bind_param("ss", $username, $password); // ⚠️ No hashing — for demo only
            $stmt_insert->execute();
        }

        // Set session and redirect
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username and password cannot be empty.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #c2b2d3ff, #758db8ff, #6ba3b4ff, #228270ff);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            width: 400px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            padding: 35px 40px;
            position: relative;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group i {
            position: absolute;
            top: 14px;
            left: 12px;
            color: #888;
            font-size: 16px;
            transition: 0.3s ease;
        }

        .input-group input {
            width: 100%;
            padding: 14px 12px 14px 40px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            border-color: #2575fc;
            box-shadow: 0 0 8px rgba(37, 117, 252, 0.4);
        }

        .input-group input:focus + label,
        .input-group input:not(:placeholder-shown) + label {
            top: -10px;
            left: 35px;
            font-size: 12px;
            background: white;
            padding: 0 4px;
            color: #2575fc;
        }

        .input-group label {
            position: absolute;
            top: 14px;
            left: 40px;
            pointer-events: none;
            color: #aaa;
            font-size: 16px;
            transition: 0.3s ease;
            background: transparent;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #2575fc;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s ease;
        }

        .btn:hover {
            background: #1a5ed9;
        }

        .google-btn {
            margin-top: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            color: #444;
            border: 1px solid #ccc;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .google-btn i {
            margin-right: 10px;
            color: #db4437;
            transition: transform 0.2s ease;
        }

        .google-btn:hover {
            background: #f9f9f9;
        }

        .google-btn:hover i {
            transform: scale(1.2);
        }

        /* Animation for error (example, not triggered via JS yet) */
        .shake {
            animation: shake 0.3s;
        }

        @keyframes shake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            50% { transform: translateX(5px); }
            75% { transform: translateX(-5px); }
            100% { transform: translateX(0); }
        }

    </style>
</head>
<body>

<div class="card">
    <h2><i class="fa fa-user-circle"></i> Login</h2>

    <form method="POST" action="login.php">
        <div class="input-group">
            <i class="fa fa-user"></i>
            <input type="text" name="username" placeholder=" " required>
            <label>Username</label>
        </div>

        <div class="input-group">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder=" " required>
            <label>Password</label>
        </div>

        <button type="submit" class="btn">Login</button>

        <div class="google-btn">
            <i class="fab fa-google"></i> Continue with Google
        </div>
    </form>
</div>

</body>
</html>

