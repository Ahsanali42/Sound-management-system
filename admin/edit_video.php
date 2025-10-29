<?php
include '../includes/db.php';
session_start(); 
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../user/login.php");
    exit();
}
$videoId = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($videoId <= 0) {
    die('<div class="alert alert-danger">Invalid video ID.</div>');
}


$videoData = $conn->query("SELECT * FROM videos WHERE id = $videoId")->fetch_assoc();
if (!$videoData) {
    die('<div class="alert alert-danger">Video not found.</div>');
}


$title    = $videoData['title'];
$album    = $videoData['album'];
$artist   = $videoData['artist'];
$genre    = $videoData['genre'];
$year     = $videoData['year'];
$language = $videoData['language'];
$file     = $videoData['file'];
$image    = $videoData['image'];

$error = $success = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = $_POST['title'];
    $album    = $_POST['album'];
    $artist   = $_POST['artist'];
    $genre    = $_POST['genre'];
    $year     = $_POST['year'];
    $language = $_POST['language'];

    
    if (!empty($_FILES['image']['name'])) {
        if (!is_dir('../uploads/video_thumbnails')) {
            mkdir('../uploads/video_thumbnails', 0777, true);
        }
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/video_thumbnails/' . $image);
    }

    
    if (!empty($_FILES['file']['name'])) {
        if (!is_dir('../uploads/videos')) {
            mkdir('../uploads/videos', 0777, true);
        }
        $file = time() . "_" . $_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], '../uploads/videos/' . $file);
    }

    $updateQuery = "
        UPDATE videos 
        SET 
            title='$title', 
            album='$album', 
            artist='$artist', 
            genre='$genre', 
            year='$year', 
            language='$language', 
            file='$file', 
            image='$image'
        WHERE id=$videoId
    ";

    if ($conn->query($updateQuery)) {
        $success = "Video updated successfully!";
    } else {
        $error = "Failed to update video.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <title>Edit Video</title>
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
.btn-success, .btn-secondary{
  margin-top: 40px;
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
      <h2>Edit Video</h2>
      <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
      <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

      <form method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($title); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Album</label>
          <input type="text" name="album" class="form-control" value="<?php echo htmlspecialchars($album); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Artist</label>
          <input type="text" name="artist" class="form-control" value="<?php echo htmlspecialchars($artist); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Genre</label>
          <input type="text" name="genre" class="form-control" value="<?php echo htmlspecialchars($genre); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Year</label>
          <input type="text" name="year" class="form-control" value="<?php echo htmlspecialchars($year); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Language</label>
          <input type="text" name="language" class="form-control" value="<?php echo htmlspecialchars($language); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Thumbnail (Image)</label>
          <input type="file" name="image" class="form-control" accept="image/*">
          <small>Current: <?php echo $image; ?></small>
        </div>
        <div class="col-md-6">
          <label class="form-label">Video File (MP4)</label>
          <input type="file" name="file" class="form-control" accept="video/mp4">
          <small>Current: <?php echo $file; ?></small>
        </div>
        <div class="col-12">
          <button class="btn btn-success">Update Video</button>
          <a href="video_manage.php" class="btn btn-secondary">Back</a>
        </div>
      </form>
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
