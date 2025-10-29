<?php
require_once '../includes/db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email)) {
        $errors['email'] = 'Email is required.';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required.';
    }

    if (empty($errors)) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $query = $conn->prepare($sql);
        $query->bind_param("s", $email);
        $query->execute();
        $result = $query->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['is_admin'] = $user['is_admin'];

                header('Location: ' . ($user['is_admin'] ? '../admin/index.php' : '../index.php'));
                exit;
            } else {
                $errors['general'] = 'Invalid email or password.';
            }
        } else {
            $errors['general'] = 'Invalid email or password.';
        }

        $query->close(); 
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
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
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }
        .background .shape {
            width: 200px;
            height: 200px;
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
            width: 500px;
            background: rgba(255,255,255,0.13);
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            padding: 40px 35px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,0.1);
            box-shadow: 0 0 40px rgba(8,7,16,0.6);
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
        .error {
            font-size: 13px;
            color: #ffb3b3;
            margin-top: 5px;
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
        .general-error {
            text-align: center;
            color: #ff8080;
            margin-top: 10px;
            font-size: 14px;
        }
        .signup {
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
        }
        .signup a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            margin-left: 5px;
        }
        .signup a:hover {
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

    <form method="post" action="login.php" novalidate>
        <h3>Login Here</h3>

        <?php if (isset($errors['general'])): ?>
            <div class="general-error"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>

        <label for="email">Email</label>
        <input
            type="text"
            id="email"
            name="email"
            placeholder="Enter Email"
            value="<?= htmlspecialchars($email) ?>"
        >
        <?php if (isset($errors['email'])): ?>
            <div class="error"><?= htmlspecialchars($errors['email']) ?></div>
        <?php endif; ?>

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter Password"
        >
        <?php if (isset($errors['password'])): ?>
            <div class="error"><?= htmlspecialchars($errors['password']) ?></div>
        <?php endif; ?>

        <button type="submit">Log In</button>

        <div class="signup">
            Don't have an account?
            <a href="../user/signup.php">Signup</a>
        </div>
    </form>
</body>
</html>


