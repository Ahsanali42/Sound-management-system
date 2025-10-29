<?php
include '../includes/db.php';
session_start(); 
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../user/login.php");
    exit();
}
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$video = $conn->query("SELECT * FROM videos WHERE id = $id")->fetch_assoc();

if (!$video) {
    echo '<div class="alert alert-danger">Video not found.</div>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <title>Video Detail</title>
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
.btn-success, .btn-secondary{
  margin-top: 40px;
}
.video-detail-wrapper {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      padding: 100px 30px;
    }

    .left-section {
      flex: 1;
      min-width: 700px;
      max-width: 700px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 20px;
    }

    .left-section video {
      width: 100%;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(17, 239, 228, 0.4);
    }

    .right-section {
      flex: 2;
      min-width: 150px;
    }

    .right-section table {
      width: 100%;
    }

    .right-section th {
      width: 150px;
      text-align: left;
      vertical-align: top;
    }

    @media (max-width: 768px) {
      .video-detail-wrapper {
        flex-direction: column;
      }
      .left-section, .right-section {
        max-width: 100%;
      }
    }
    .table tr th{
        color: white;
    }
</style>
<body class="">
  <div class="wrapper">
      <!-- sidebar start -->
      <?php include '../includes/admin_sidebar.php'; ?>
      <!-- sidebar end -->

      <!-- navbar start -->
      <?php include '../includes/admin_header.php'; ?>
      <!-- navbar end -->

      <!-- content start -->
      <div class="main_2">
    <h2>Video Detail</h2>

    <div class="video-detail-wrapper">
      
      <!-- LEFT SIDE: Video Player -->
      <div class="left-section">
        <?php if ($video['file']): ?>
          <video controls>
            <source src="../uploads/videos/<?php echo $video['file']; ?>" type="video/mp4">
            Your browser does not support the video tag.
          </video>
        <?php else: ?>
          <p>No video file available.</p>
        <?php endif; ?>
      </div>

      <!-- RIGHT SIDE: Video Details -->
      <div class="right-section">
        <table class="table table-bordered table-striped">
          <tr><th>Title</th><td><?php echo htmlspecialchars($video['title']); ?></td></tr>
          <tr><th>Album</th><td><?php echo htmlspecialchars($video['album']); ?></td></tr>
          <tr><th>Artist</th><td><?php echo htmlspecialchars($video['artist']); ?></td></tr>
          <tr><th>Genre</th><td><?php echo htmlspecialchars($video['genre']); ?></td></tr>
          <tr><th>Year</th><td><?php echo htmlspecialchars($video['year']); ?></td></tr>
          <tr><th>Language</th><td><?php echo htmlspecialchars($video['language']); ?></td></tr>
        </table>
        <a href="video_manage.php" class="btn btn-secondary">Back to Video List</a>
      </div>

    </div>
  </div>
      <!-- end content -->
        </div>
      <!-- footer start -->
      <?php include '../includes/admin_footer.php'; ?>
      <!-- footer end -->

      <!-- script files -->
      <?php include '../includes/js.php'; ?>
  </div>
</body>
</html>