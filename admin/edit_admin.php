<?php
include '../includes/db.php'; 
session_start(); 
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../user/login.php");
    exit();
}
$message = "";


if (isset($_SESSION['admin_id'])) {
    $current_status = 'active';
} else {
    $current_status = 'inactive';
}


if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Admin ID!");
}

$admin_id = intval($_GET['id']);


$getAdmin = $conn->query("SELECT * FROM users WHERE id = $admin_id AND is_admin = 1");
if ($getAdmin->num_rows == 0) {
    die("Admin not found!");
}
$adminData = $getAdmin->fetch_assoc();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    

    $status   = $current_status;

    $password_query = "";
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $password_query = ", password = '$password'";
    }

 
    $checkEmail = $conn->query("SELECT id FROM users WHERE email = '$email' AND id != $admin_id");
    if ($checkEmail->num_rows > 0) {
        $message = "<div class='alert alert-danger'>Email already exists!</div>";
    } else {
        $updateAdmin = $conn->query("
            UPDATE users 
            SET name = '$name', email = '$email', phone = '$phone', address = '$address', status = '$status' $password_query
            WHERE id = $admin_id AND is_admin = 1
        ");

        if ($updateAdmin) {
            $message = "<div class='alert alert-success'>Admin details updated successfully!</div>";
            $getAdmin = $conn->query("SELECT * FROM users WHERE id = $admin_id AND is_admin = 1");
            $adminData = $getAdmin->fetch_assoc();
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
  <title>Edit Admin</title>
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
  width: 50%;
  padding: 10px;
}
.btn {
  margin-top: 10px;
}
</style>

<body>
  <div class="wrapper">
    <?php include '../includes/admin_sidebar.php'; ?>
    <?php include '../includes/admin_header.php'; ?>

    <div class="main_2">
      <h2>Edit Admin</h2>
      <?php echo $message; ?>
      <form method="POST" action="">
        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($adminData['name']); ?>" placeholder="Full Name" required>
        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($adminData['email']); ?>" placeholder="Email Address" required>
        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($adminData['phone']); ?>" placeholder="Phone Number">
        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($adminData['address']); ?>" placeholder="Address">
        <input type="password" name="password" class="form-control" placeholder="New Password (Leave blank if unchanged)">
        
        <label>Status:</label>
        <input type="text" class="form-control" value="<?php echo ucfirst($current_status); ?>" readonly>

        <button type="submit" class="btn btn-success">Update Admin</button>
        <a href="admin_user.php" class="btn btn-secondary">Back</a>
      </form>
    </div>

    <?php include '../includes/admin_footer.php'; ?>
  </div>

  <?php include '../includes/js.php'; ?>
</body>
</html>
