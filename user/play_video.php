<?php
include '../includes/db.php';
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: ../user/login.php");
    exit();
}
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Music</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<link rel="stylesheet"
href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poiret+One&display=swap+Script:wght@400..700" rel="stylesheet">

  <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <script src="https://unpkg.com/wavesurfer.js@7"></script>
  
<!-- HEAD -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="../browse-music/music.css">
  
</head>
<style>
    .main_2{
        height: 150vh;
    }
    .main_2 h2{
      margin-top: 20px;
    }
    .video-detail-wrapper{
       margin-top: 20px;
    }
    .navbar{
    margin-top: 40px;
   }
   .sidebar{
    margin-top: 40px;
   }
   .main-content{
    margin-top: 40px;
   }
</style>
<body>
 <!-- Topbar -->
    <div class="topbar d-flex justify-content-between align-items-center py-2 px-4 text-white fixed-top w-100"style="background-color:rgba(255, 106, 193, 0.7); z-index: 1031;">
      
      <!-- Left: Social Icons -->
      <div class="social-icons d-flex gap-3">
        <i class="bi bi-facebook"></i>
        <i class="bi bi-instagram"></i>
        <i class="bi bi-twitter"></i>
        <i class="bi bi-google"></i>
      </div>
  
      <!-- Right: Links -->
      <div class="auth-links text-end">
        <a href="../user/logout.php" class="topbar-link text-white text-decoration-none me-3">Logout</a>
        <span class="text-white">|</span>
        <a href="#" class="topbar-link text-white text-decoration-none mx-3">
  <?php echo htmlspecialchars($user_name); ?>
</a>

        <span class="text-white">|</span>
        <a href="#" class="topbar-link text-white text-decoration-none ms-3">
          <i class="bi bi-bell"></i> Cart
        </a>
      </div>
    </div>  
  <div class="section">
<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg main-navbar">
  <div class="container-fluid px-4">
    <a class="navbar-brand text-white fw-bold" href="#">
      <img src="../browse-music/music-pics/logo.png" alt="main-navbar" height="50" class="me-2">
    </a>

    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#main-navbar"aria-controls="main-navbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

 <div class="collapse navbar-collapse justify-content-center" id="main-navbar">
        <ul class="navbar-nav gap-3">
          
          <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
          <!-- Mobile Only Free Music -->
          <li class="nav-item d-lg-none">
            <a class="nav-link" href="free-music.html">Free Music</a></li>
          <li class="nav-item"><a class="nav-link" href="../browse-music/browse_music.php">Browse Music</a></li>
          <li class="nav-item"><a class="nav-link" href="../about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="../contact.php">Contact Us</a></li>
        </ul>
      </div>
      <div class="d-none d-lg-block">
        <a href="../user/search.php" class="btn btn-outline-light rounded-pill px-4">Search</a>
      </div>
    </div>
</nav>
<div class="page-wrapper">

<aside class="sidebar">
  <ul class="list-group">

    <!-- Genre -->
    <li class="list-group-item dropdown">
      <a class="dropdown-toggle d-flex align-items-center justify-content-between" href="#" data-bs-toggle="dropdown">
        <span><i class='bx bx-music me-2'></i> Genre</span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end w-100">
           <li><a class="dropdown-item text-black text-decoration-none" href="cool-music.html">Cool</a></li>
           <li><a class="dropdown-item text-black text-decoration-none" href="cinematic-music.html">Cinematic</a></li>
           <li><a class="dropdown-item text-black text-decoration-none" href="positive-music.html">Positive</a></li>
           <li><a class="dropdown-item text-black text-decoration-none" href="calm.html">Calm</a></li>
           <li><a class="dropdown-item text-black text-decoration-none" href="energizing-music.html">Energizing</a></li>
           <li><a class="dropdown-item text-black text-decoration-none" href="Action.html">Action</a></li>
           <li><a class="dropdown-item text-black text-decoration-none" href="rock-music.html">Rock</a></li>
           <li><a class="dropdown-item text-black text-decoration-none" href="folk-music.html">Folk</a></li>
      </ul>
    </li>

    <!-- Mood -->
    <li class="list-group-item dropdown">
      <a class="dropdown-toggle d-flex align-items-center justify-content-between" href="#" data-bs-toggle="dropdown">
        <span><i class='bx bx-happy me-2'></i> Mood</span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end w-100">
        <li><a class="dropdown-item" href="#">Happy</a></li>
        <li><a class="dropdown-item" href="#">Sad</a></li>
        <li><a class="dropdown-item" href="#">Energetic</a></li>
      </ul>
    </li>

    <!-- Theme -->
    <li class="list-group-item dropdown">
      <a class="dropdown-toggle d-flex align-items-center justify-content-between" href="#" data-bs-toggle="dropdown">
        <span><i class='bx bx-brush me-2'></i> Theme</span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end w-100">
        <li><a class="dropdown-item" href="#">Corporate</a></li>
        <li><a class="dropdown-item" href="#">Wedding</a></li>
      </ul>
    </li>

    <!-- Instrument -->
    <li class="list-group-item dropdown">
      <a class="dropdown-toggle d-flex align-items-center justify-content-between" href="#" data-bs-toggle="dropdown">
        <span><i class='bx bx-guitar-amp me-2'></i> Instrument</span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end w-100">
        <li><a class="dropdown-item" href="#">Guitar</a></li>
        <li><a class="dropdown-item" href="#">Piano</a></li>
      </ul>
    </li>

    <!-- Energy Level -->
    <li class="list-group-item dropdown">
      <a class="dropdown-toggle d-flex align-items-center justify-content-between" href="#" data-bs-toggle="dropdown">
        <span><i class='bx bx-bar-chart me-2'></i> Energy Level</span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end w-100">
        <li><a class="dropdown-item" href="#">Low</a></li>
        <li><a class="dropdown-item" href="#">Medium</a></li>
        <li><a class="dropdown-item" href="#">High</a></li>
      </ul>
    </li>

    <!-- Duration -->
    <li class="list-group-item dropdown">
      <a class="dropdown-toggle d-flex align-items-center justify-content-between" href="#" data-bs-toggle="dropdown">
        <span><i class='bx bx-time me-2'></i> Duration</span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end w-100">
        <li><a class="dropdown-item" href="#">0–1 min</a></li>
        <li><a class="dropdown-item" href="#">1–3 min</a></li>
        <li><a class="dropdown-item" href="#">3+ min</a></li>
      </ul>
    </li>

    <!-- Free Music Only -->
    <li class="list-group-item">
      <i class='bx bx-music-note me-2'></i> Free Music Only
    </li>

  </ul>
</aside>  
      <main class="main-content">







      <!-- content start -->
      <div class="main_2">
    <h2>Video</h2>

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
      </div>

    </div>
  </div>
      <!-- end content -->


</main>
</div>
</div>

<!--Footer-->

<footer class=" text-center"  style="background:  rgba(26, 14, 129, 0.226);">
  <!-- Grid container -->
  <div class="container p-4 pb-0" >
    <!-- Section: Social media -->
    <section class="mb-4" >
      <!-- Facebook -->
      <a
      data-mdb-ripple-init
        class="btn text-white btn-floating m-1"
        style="background-color: #3b5998;"
        href="#!"
        role="button"
        ><i class="bi bi-facebook"></i
      ></a>

      <!-- Twitter -->
      <a
        data-mdb-ripple-init
        class="btn text-white btn-floating m-1"
        style="background-color: #55acee;"
        href="#!"
        role="button"
        ><i class="bi bi-twitter"></i
      ></a>

      <!-- Google -->
      <a
        data-mdb-ripple-init
        class="btn text-white btn-floating m-1"
        style="background-color: #dd4b39;"
        href="#!"
        role="button"
        ><i class="bi bi-google"></i
      ></a>

      <!-- Instagram -->
      <a
        data-mdb-ripple-init
        class="btn text-white btn-floating m-1"
        style="background-color: #ac2bac;"
        href="#!"
        role="button"
        ><i class="bi bi-instagram"></i
      ></a>

      <!-- Linkedin -->
      <a
        data-mdb-ripple-init
        class="btn text-white btn-floating m-1"
        style="background-color: #0082ca;"
        href="#!"
        role="button"
        ><i class="bi bi-linkedin"></i
      ></a>
      
   
    </section>
    <!-- Section: Social media -->
  </div>
  <!-- Grid container -->

  <!-- Copyright -->
  <div class="text-center p-3" style="background-color: rgba(25, 14, 129, 0.507);">
    © 2020 Copyright:
    <a class="text-body" href="https://mdbootstrap.com/">MDBootstrap.com</a>
  </div>
  <!-- Copyright -->
</footer>
<!--Footer-->

<script src="https://unpkg.com/wavesurfer.js"></script>
<script src="java.js"></script>
<!-- BODY END -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/wavesurfer.js@7"></script>
<script>
  // REMOVE all wavesurfer-related JS
</script>
<script>
  // Auto-pause other audio players
  document.querySelectorAll('audio').forEach((audio) => {
    audio.addEventListener('play', function () {
      document.querySelectorAll('audio').forEach((otherAudio) => {
        if (otherAudio !== this) {
          otherAudio.pause();
        }
      });
    });
  });
</script>
<!-- rating  -->
 <script>
  document.querySelectorAll('.star-rating').forEach(ratingContainer => {
    const stars = ratingContainer.querySelectorAll('.star');

    stars.forEach((star, idx) => {
      star.addEventListener('click', () => {
        stars.forEach((s, i) => {
          if (i <= idx) {
            s.classList.add('selected');
          } else {
            s.classList.remove('selected');
          }
        });

        // Optional: Get rating value and item ID
        const ratingValue = idx + 1;
        const songId = ratingContainer.dataset.id;

        console.log(`Rated song ID ${songId} with ${ratingValue} stars`);
        
        // 🔁 Optional AJAX to send rating to backend here
      });
    });
  });
</script>

</body>
</html>