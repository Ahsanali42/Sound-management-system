<?php
session_start();
require_once '../includes/db.php';

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';


    if (empty($name)) {
        $errors['name'] = 'Name is required';
    }


    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    } else {
        $emailCheck = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $emailCheck->bind_param("s", $email);
        $emailCheck->execute();
        $emailCheck->store_result();

        if ($emailCheck->num_rows > 0) {
            $errors['email'] = 'Email already exists';
        }

        $emailCheck->close();
    }


    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters';
    }

    
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $userInsert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $userInsert->bind_param("sss", $name, $email, $hashedPassword);

        if ($userInsert->execute()) {
            $_SESSION['success_message'] = 'Registration successful! Please login.';
            $userInsert->close();
            header("Location: login.php");
            exit;
        } else {
            $errors['general'] = 'Something went wrong. Please try again.';
        }

        $userInsert->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Signup</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
    font-family: 'Poppins', sans-serif;
    background: url('1.jpg') no-repeat center center fixed;
    background-size: cover;
    width: 100vw;
    height: 100vh;
    margin: 0;
    padding: 0;
    overflow: hidden;
}
        .background {
            width: 430px;
            height: 520px;
            position: absolute;
            transform: translate(-50%,-50%);
            left: 50%;
            top: 50%;
        }
        .background .shape {
            height: 200px;
            width: 200px;
            position: absolute;
            border-radius: 50%;
        }
        .shape:first-child {
            background: linear-gradient(#1845ad, #23a2f6);
            left: -80px;
            top: -80px;
        }
        .shape:last-child {
            background: linear-gradient(to right, #8d10e6ff, #9758efff);
            right: -30px;
            bottom: -80px;
        }
        form {
            width: 400px;
            background: rgba(255,255,255,0.13);
            position: absolute;
            transform: translate(-50%,-50%);
            top: 50%;
            left: 50%;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,0.1);
            box-shadow: 0 0 40px rgba(8,7,16,0.6);
            padding: 40px 35px;
            color: #fff;
        }
        form h3 {
            font-size: 32px;
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 20px;
            font-size: 16px;
        }
        input {
            width: 100%;
            height: 50px;
            margin-top: 8px;
            border-radius: 5px;
            background: rgba(255,255,255,0.07);
            padding: 0 10px;
            font-size: 14px;
            color: #fff;
            border: none;
        }
        input::placeholder {
            color: #e5e5e5;
        }
        button {
            margin-top: 30px;
            width: 100%;
            background: #fff;
            color: #080710;
            font-weight: 600;
            font-size: 16px;
            border: none;
            padding: 15px 0;
            border-radius: 5px;
            cursor: pointer;
        }
        .error {
            font-size: 13px;
            color: #ffb3b3;
            margin-top: 5px;
        }
        .general-error {
            text-align: center;
            color: #ff8080;
            margin-top: 10px;
            font-size: 14px;
        }
        .login {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
        }
        .login a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            margin-left: 5px;
        }
        .login a:hover {
            color: #23a2f6;
            text-decoration: underline;
            
        }
    </style>
</head>
<body>
<div class="background">
    <div class="shape"></div>
    <div class="shape"></div>
</div>

<form method="post" action="signup.php" novalidate>
    <h3>Signup Here</h3>

    <?php if (isset($errors['general'])): ?>
        <div class="general-error"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>

    <label for="name">Name</label>
    <input type="text" id="name" name="name" placeholder="Enter your name" value="<?= htmlspecialchars($name) ?>">
    <?php if (isset($errors['name'])): ?>
        <div class="error"><?= htmlspecialchars($errors['name']) ?></div>
    <?php endif; ?>

    <label for="email">Email</label>
    <input type="text" id="email" name="email" placeholder="Enter your email" value="<?= htmlspecialchars($email) ?>">
    <?php if (isset($errors['email'])): ?>
        <div class="error"><?= htmlspecialchars($errors['email']) ?></div>
    <?php endif; ?>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Enter password">
    <?php if (isset($errors['password'])): ?>
        <div class="error"><?= htmlspecialchars($errors['password']) ?></div>
    <?php endif; ?>

    <label for="confirm_password">Confirm Password</label>
    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password">
    <?php if (isset($errors['confirm_password'])): ?>
        <div class="error"><?= htmlspecialchars($errors['confirm_password']) ?></div>
    <?php endif; ?>

    <button type="submit">Sign Up</button>

    <div class="login">
        Already have an account?
        <a href="../user/login.php">Login</a>
    </div>
</form>
</body>
</html>
