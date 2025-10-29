<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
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
.sidebar-wrapper{
  background-image: linear-gradient(to bottom left, #00f2c3, #0098f0, #00f2c3) !important;
  min-width: 260px;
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
.nav-item p{
  font-size: 16px;
}

</style>
<body>
   <!-- sidebat start  -->
<div class="sidebar">
      <!--
        Tip 1: You can change the color of the sidebar using: data-color="blue | green | orange | red"
    -->
      <div class="sidebar-wrapper">
        <div class="logo">
          <a href="javascript:void(0)" class="simple-text logo-mini">
            
          </a>
          <a href="javascript:void(0)" class="simple-text logo-normal">
            DJoz
          </a>
        </div>
        <ul class="nav">
          <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <a href="../admin/index.php">
              <i class="tim-icons icon-chart-pie-36"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'music_manage.php' ? 'active' : ''; ?>">
            <a href="../admin/music_manage.php">
              <i class="fa-solid fa-music"></i>
              <p>Manage Musuc</p>
            </a>
          </li>
          <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'video_manage.php' ? 'active' : ''; ?>">
            <a href="../admin/video_manage.php">
              <i class="fa-solid fa-video"></i>
              <p>Manage Videos</p>
            </a>
          </li>
          <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'catogeries_manage.php' ? 'active' : ''; ?>">
            <a href="../admin/catogeries_manage.php">
              <i class="fa-solid fa-list"></i>
              <p>Manage Catogeries</p>
            </a>
          </li>
          <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'user_manage.php' ? 'active' : ''; ?>">
            <a href="../admin/user_manage.php">
              <i class="fa-solid fa-users"></i>
              <p>Manage Users</p>
            </a>
          </li>
          <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_user.php' ? 'active' : ''; ?>">
            <a href="../admin/admin_user.php">
              <i class="fa fa-user-shield"></i>
              <p>Admin Users</p>
            </a>
          </li>
        </ul>
      </div>
    </div>
    <!-- sidebat end  -->
</body>
</html>

 