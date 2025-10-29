<?php

include '../includes/db.php'; 
session_start(); 
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../user/login.php");
    exit();
}
$status = 'inactive';
$status = 'active'; 


$query = $conn->query("SELECT * FROM users WHERE id = $admin_id AND is_admin = 1");
if ($query->num_rows == 0) {
    die("Admin profile not found!");
}

$admin = $query->fetch_assoc();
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

.status-active {
  color: green;
  font-weight: bold;
}
.status-inactive {
  color: red;
  font-weight: bold;
}
.profile-box{
  display: flex;
  flex-direction: column;
  row-gap: 20px;
}
.profile-box h3{
  font-size: 35px;
}
.profile-box p{
  font-size: 16px;
}
.profile-box strong{
  font-size: 20px;
  margin-right: 10px;
}
.btn{
  width: 200px;
}
</style>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <?php include '../includes/admin_sidebar.php'; ?>

    <!-- Navbar -->
    <?php include '../includes/admin_header.php'; ?>

    <!-- Profile Content -->
    <div class="main_2">
      <div class="profile-box">
        <h3>Admin Profile</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($admin['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($admin['phone']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($admin['address']); ?></p>
        <p><strong>Status:</strong> 
          <?php echo $status == 'active' ? "<span class='status-active'>Active</span>" : "<span class='status-inactive'>Inactive</span>"; ?>
        </p>
        <a href="admin_edit_profile.php?id=<?php echo $admin['id']; ?>" class="btn btn-success">Edit Profile</a>
      </div>
    </div>

    <!-- Footer -->
    <?php include '../includes/admin_footer.php'; ?>
  </div>

  <!-- JS -->
  <?php include '../includes/js.php'; ?>
</body>
</html>
