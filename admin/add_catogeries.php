<?php
include '../includes/db.php';
session_start(); 
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../user/login.php");
    exit();
}
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);

    if (empty($name)) {
        $error = "Category name is required.";
    } else {
        $query = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $query->bind_param("s", $name);

        if ($query->execute()) {
            $success = "Category added successfully.";
        } else {
            $error = "Failed to add category.";
        }
        $query->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <title>Add Catogeries</title>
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
.wrapper
{
  height: 10px !important;
}

.main_2 {
  width: 70%;
  margin: 0 auto;
  margin-left: 300px;
  padding-top: 100px; 
  min-height: calc(100vh - 100px); 
}
.dropdown-menu .dropdown-item {
  color: black !important;
}
.photo h4 {
  color: white;
  margin: 0;
  padding: 0;
  font-size: 16px;
}

.photo {
  width: 100px;
  max-width: none;
  overflow: visible;
  display: inline-block;
}
.dropdown-toggle {
  padding: 0;
  width: 70px;
}
.navbar .photo {
  width: 60px;
}
  .sidebar .nav li.active > a:before {
  content: " ";
  position: absolute;
  height: 6px;
  width: 6px;
  top: 22px;
  left: -4px;
  background: #000000ff !important;
  border-radius: 50%;
}
.sidebar-wrapper, .sidebar{
  background-image: linear-gradient(to bottom left, #00f2c3, #0098f0, #00f2c3) !important;
  min-width: 210px;
}
.txt{
  color: #0e0d0dba !important;
  font-weight: bold !important;
  font-size: 12px !important;
  font-family: "Montserrat", sans-serif;
  font-optical-sizing: auto;
  font-style: normal;
}
.form-control{
  transition: color 0.3s ease-in-out, border-color 0.3s ease-in-out, background-color 0.3s ease-in-out;
}
.form-control:focus{
  border-color: #00f2c3;
}
.table{
  width: 60%;
}
#name{
    height: 60px;
}
#name:focus{
  font-size: 15px;
}
#name::placeholder{
    font-size: 15px;
}
.label_txt{
    font-size: 18px;
}
.btn{
    margin-left: 20px;
}
</style>
<body class="">
  <div class="wrapper">
      <!-- sidebar end  -->
          <?php include '../includes/admin_sidebar.php'; ?>
      <!-- sidebar end  -->

      <!-- narbar start -->
          <?php include '../includes/admin_header.php'; ?>
            
      <!-- navbar end  -->

      <!-- content start  -->
        <div class="main_2">
    <h2>Add New Category</h2>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
      <div class="col-md-6">>
        <label for="name" class="label_txt">Category Name</label>
        <input type="text" name="name" id="name" class="form-control" placeholder="Enter category name" required>
      </div>
      <br>
      <button type="submit" class="btn btn-success">Add Category</button>
      <a href="catogeries_manage.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
      <!-- end content -->


      <?php include '../includes/admin_footer.php'; ?>
  <!-- script files  -->
   <?php include '../includes/js.php'; ?>
</body>
</html>
