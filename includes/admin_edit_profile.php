<?php
include '../includes/db.php'; 
session_start(); 
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../user/login.php");
    exit();
}


$admin_id = 1; 

$message = "";

$query = $conn->query("SELECT * FROM users WHERE id = $admin_id AND is_admin = 1");
if ($query->num_rows == 0) {
    die("Admin profile not found!");
}
$admin = $query->fetch_assoc();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $address = $_POST['address'];


    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $update_query = $conn->query("UPDATE users 
         SET name='$name', email='$email', phone='$phone', address='$address', password='$password' 
        WHERE id = $admin_id AND is_admin = 1");
    } else {
        $update_query = $conn->query("UPDATE users 
        SET name='$name', email='$email', phone='$phone', address='$address' 
        WHERE id = $admin_id AND is_admin = 1");
    }

    if ($update_query) {
        $message = "<div class='alert alert-success'>Profile updated successfully!</div>";

        $query = $conn->query("SELECT * FROM users WHERE id = $admin_id AND is_admin = 1");
        $admin = $query->fetch_assoc();
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <!-- <link rel="icon" type="image/png" href="../assets/img/favicon.png"> -->
  <title>Dashboard</title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet" />
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
  <!-- Nucleo Icons -->
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <!-- CSS Files -->
  <link href="../assets/css/black-dashboard.css?v=1.0.0" rel="stylesheet" />
  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link href="../assets/demo/demo.css" rel="stylesheet" />
  <!-- fontawesome cdn // -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<style>
.main_2 {
  width: 50%;
  margin: 0 auto;
  margin-left: 300px;
  padding-top: 100px;
}
.main_2 h2{
    font-size: 32px;
}
.form-control {
  margin-bottom: 15px;
  width: 60%;
  padding: 10px;
}
.btn{
    margin-left: 20px;
}
</style>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <?php include '../includes/admin_sidebar.php'; ?>

    <!-- Navbar -->
    <?php include '../includes/admin_header.php'; ?>

    <!-- Profile Edit Content -->
    <div class="main_2">
      <h2>Edit Admin Profile</h2>
      <?php echo $message; ?>
      <form method="POST" action="">
        <div class="col-md-6">
            <label for="name">Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($admin['name']); ?>" required>
        </div>
        <div class="col-md-6">
            <label for="name">Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
        </div>
        <div class="col-md-6">
            <label for="name">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($admin['phone']); ?>">
        </div>
        <div class="col-md-6">
            <label for="name">Address</label>
            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($admin['address']); ?>">
        </div>
        <div class="col-md-6">
            <label for="name">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter new password (optional)">
        </div>

        <button type="submit" class="btn btn-success">Update Profile</button>
        <a href="admin_profile.php" class="btn btn-secondary">Back</a>
      </form>
    </div>

    <!-- Footer -->
    <?php include '../includes/admin_footer.php'; ?>
  </div>

  <!-- JS -->
  <?php include '../includes/js.php'; ?>
</body>
</html>
