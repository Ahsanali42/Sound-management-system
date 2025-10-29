<?php
include '../includes/db.php';

session_start(); 
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../user/login.php");
    exit();
}

$total_music = $conn->query("SELECT COUNT(*) as total FROM music")->fetch_assoc()['total'];


$total_videos = $conn->query("SELECT COUNT(*) as total FROM videos")->fetch_assoc()['total'];


$total_categories = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];


$total_admins = $conn->query("SELECT COUNT(*) as total FROM users WHERE is_admin = 1")->fetch_assoc()['total'];


$total_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE is_admin = 0")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Dashboard</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet" />
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../assets/css/black-dashboard.css?v=1.0.0" rel="stylesheet" />
  <link href="../assets/demo/demo.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>
<style>
 .wrapper
{
  height: 10px !important;
}
.main_2 {
  width: 80%;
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
.radius-10 {
    border-radius: 10px !important;
}

.border-info {
    border-left: 5px solid  #0dcaf0 !important;
    border-right: 5px solid  #0dcaf0 !important;
    border-top: 2px solid  #b6f3ffff !important;
}
.border-danger {
    border-left: 5px solid  #fd3550 !important;
    border-right: 5px solid  #fd3550 !important;
    border-top: 2px solid  #f7919eff !important;
}
.border-success {
    border-left: 5px solid  #15ca20 !important;
    border-right: 5px solid  #15ca20 !important;
    border-top: 2px solid  #6ff478ff !important;
}
.border-warning {
    border-left: 5px solid  #ffc107 !important;
    border-right: 5px solid  #ffc107 !important;
    border-top: 2px solid  #f5d165ff !important;
}
.border-purple {
    border-left: 5px solid #1f41ecff !important;
    border-right: 5px solid #1f41ecff !important;
    border-top: 2px solid  #7085ecff !important;
}
.card {
    position: relative;
    display: flex;
    flex-direction: column;
    width: 400px;
    min-width: 0;
    word-wrap: break-word;
    background-color: transparent;
    background-clip: border-box;
    border: 0px solid rgba(0, 0, 0, 0);
    border-radius: .25rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 6px 0 rgb(218 218 253 / 65%), 0 2px 6px 0 rgb(206 206 238 / 54%);
    height: 200px;
}

.bg-gradient-scooter {
    background: #17ead9;
    background: -webkit-linear-gradient( 
45deg
 , #17ead9, #6078ea)!important;
    background: linear-gradient( 
45deg
 , #17ead9, #6078ea)!important;
}
.widgets-icons-2 {
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #ededed;
    font-size: 27px;
    border-radius: 10px;
}
.rounded-circle {
    border-radius: 50%!important;
}
.text-white {
    color: #000!important;
}
.ms-auto {
    margin-left: auto!important;
}
.bg-gradient-bloody {
    background: #f54ea2;
    background: -webkit-linear-gradient( 
45deg
 , #f54ea2, #ff7676)!important;
    background: linear-gradient( 
45deg
 , #f54ea2, #ff7676)!important;
}

.bg-gradient-ohhappiness {
    background: #00b09b;
    background: -webkit-linear-gradient( 
45deg
 , #00b09b, #96c93d)!important;
    background: linear-gradient( 
45deg
 , #00b09b, #96c93d)!important;
}

.bg-gradient-blooker {
    background: #ffdf40;
    background: -webkit-linear-gradient( 
45deg
 , #ffdf40, #ff8359)!important;
    background: linear-gradient( 
45deg
 , #ffdf40, #ff8359)!important;
}
.container{
  width: 100%;
  padding: 0;
  margin-top: 50px;
}
.row{
  width: 100%;
  height: 100%;
  column-gap: 0;
}
.d_flex{
  position: absolute;
}
.column{
  position: relative;
  top: 50px;
  left: 170px;
}
.mb-0{
  font-size: 26px;
}
.my-1{
  font-size: 36px;
}
.my-2{
  font-size: 36px;
  color: #3956e3ff !important;
}

</style>
<body class="">
  <div class="wrapper">
      <?php include '../includes/admin_sidebar.php'; ?>
      <?php include '../includes/admin_header.php'; ?>
      <div class="main_2">
        <div class="container">
          <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
            <!-- Total Music -->
            <div class="col">
              <div class="card radius-10 border-start border-0 border-3 border-info">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div>
                      <p class="mb-0 text-secondary">Total Music</p>
                      <div class="column">
                      <h4 class="my-1 text-info"><?php echo $total_music; ?></h4>
                      </div>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto">
                      <i class="fa fa-music"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Total Videos -->
            <div class="col">
              <div class="card radius-10 border-start border-0 border-3 border-danger">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div>
                      <p class="mb-0 text-secondary">Total Videos</p>
                      <div class="column">
                      <h4 class="my-1 text-danger"><?php echo $total_videos; ?></h4>
                      </div>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto">
                      <i class="fa fa-video"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Total Categories -->
            <div class="col">
              <div class="card radius-10 border-start border-0 border-3 border-success">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div>
                      <p class="mb-0 text-secondary">Total Categories</p>
                      <div class="column">
                      <h4 class="my-1 text-success"><?php echo $total_categories; ?></h4>
                      </div>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                      <i class="fa fa-list"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Total Admins -->
            <div class="col">
              <div class="card radius-10 border-start border-0 border-3 border-warning">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div>
                      <p class="mb-0 text-secondary">Total Admin's</p>
                      <div class="column">
                      <h4 class="my-1 text-warning"><?php echo $total_admins; ?></h4>
                      </div>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto">
                      <i class="fa fa-user-shield"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Total Users -->
            <div class="col">
              <div class="card radius-10 border-start border-0 border-3 border-purple">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div>
                      <p class="mb-0 text-secondary">Total Users</p>
                      <div class="column">
                      <h4 class="my-2"><?php echo $total_users; ?></h4>
                      </div>
                    </div>
                      <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                      <i class="fa fa-users"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php include '../includes/admin_footer.php'; ?>
  </div>
  <?php include '../includes/js.php'; ?>
</body>
</html>
