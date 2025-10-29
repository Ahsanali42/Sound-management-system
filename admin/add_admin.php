<?php
include '../includes/db.php'; 
session_start(); 
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../user/login.php");
    exit();
}
$message = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); 
    $status   = 'inactive'; 

    
    $checkEmail = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($checkEmail->num_rows > 0) {
        $message = "<div class='alert alert-danger'>Email already exists!</div>";
    } else {
        
        $insertAdmin = $conn->query("
            INSERT INTO users (name, email, phone, address, password, is_admin, status) 
            VALUES ('$name', '$email', '$phone', '$address', '$password', 1, '$status')
        ");

        if ($insertAdmin) {
            $message = "<div class='alert alert-success'>Admin user added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Add Admin</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet" />
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../assets/css/black-dashboard.css?v=1.0.0" rel="stylesheet" />
  <link href="../assets/demo/demo.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<style>
.main_2 {
  width: 50%;
  margin: 0 auto;
  margin-left: 300px;
  padding-top: 100px;
}
.form-control {
  margin-bottom: 15px;
  width: 40%;
  padding: 10px;
}
.btn {
  margin-top: 10px;
}
</style>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <?php include '../includes/admin_sidebar.php'; ?>

    <!-- Navbar -->
    <?php include '../includes/admin_header.php'; ?>

    <!-- Content -->
    <div class="main_2">
      <h2>Add New Admin</h2>
      <?php echo $message; ?>
      <form method="POST" action="">
        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        <input type="text" name="phone" class="form-control" placeholder="Phone Number">
        <input type="text" name="address" class="form-control" placeholder="Address">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <button type="submit" class="btn btn-success">Add Admin</button>
        <a href="admin_user.php" class="btn btn-secondary">Back</a>
      </form>
    </div>

    <!-- Footer -->
    <?php include '../includes/admin_footer.php'; ?>
  </div>

  <!-- JS -->
  <?php include '../includes/js.php'; ?>
</body>
</html>
