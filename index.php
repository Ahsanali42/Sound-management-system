<?php
include 'includes/db.php';
session_start(); 

if (!isset($_SESSION['user_name'])) {
    header("Location: user/login.php");
    exit();
}

$user_id = $_SESSION['user_id'] ?? null; 
$user_name = $_SESSION['user_name'] ?? 'Guest'; 

// If user_name not set, fetch from DB using user_id
if (!$user_name && $user_id) {
    $user = $conn->prepare("SELECT name FROM users WHERE id = ?");
    $user->bind_param("i", $user_id);
    $user->execute();
    $user_result = $user->get_result();
    if ($row = $user_result->fetch_assoc()) {
        $user_name = $row['name'];
        $_SESSION['user_name'] = $user_name; 
    }
}

// Fetch latest music
$music = $conn->prepare("SELECT id, title, genre, artist, image, file FROM music ORDER BY id DESC LIMIT 5");
$music->execute();
$music = $music->get_result();

// Fetch latest videos
$video = $conn->prepare("SELECT id, title, genre, artist, image, file FROM videos ORDER BY id DESC LIMIT 5");
$video->execute();
$video = $video->get_result();

// Fetch latest YouTube feed
$youtube = $conn->prepare("SELECT id, title, image, file FROM videos ORDER BY id DESC LIMIT 3");
$youtube->execute();
$youtube = $youtube->get_result();
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Soundwave Navbar</title>
  
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  
  <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
  
  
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


  <!-- Custom CSS -->
  <link rel="stylesheet" href="custom.css">

</head>

<body>

  <!--Background banner-->
  <section style="background-image: url('sound-pics/main-banner.png'); height: 1143px; width: 100%; background-size: cover; background-position: top;">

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
        <a href="./user/logout.php" class="topbar-link text-white text-decoration-none me-3">Logout</a>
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

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg main-navbar">
  <div class="container-fluid px-4">
    <a class="navbar-brand text-white fw-bold" href="#">
      <img src="sound-pics/logo.png" alt="main-navbar" height="50" class="me-2">
    </a>

    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#main-navbar"aria-controls="main-navbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

 <div class="collapse navbar-collapse justify-content-center" id="main-navbar">
        <ul class="navbar-nav gap-3">
          
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <!-- Mobile Only Free Music -->
          <li class="nav-item d-lg-none">
            <a class="nav-link" href="../browse-music/free-music.html">Free Music</a></li>
          <li class="nav-item"><a class="nav-link" href="browse-music/browse_music.php">Browse Music</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
          <li class="nav-item d-lg-none"><a class="nav-link" href="../browse-music/free-music.html">Create New Account?</a></li>
        </ul>
      </div>
  
      <div class="d-none d-lg-block">
        <a href="user/search.php" class="btn btn-outline-light rounded-pill px-4">Search</a>
      </div>
    </div>
</nav>

  <div class="hero-content text-center d-flex flex-column justify-content-center align-items-center h-100">
    <p class="single">New single</p>
    <h1 class="hero-heading">Feel the Heartbeat of Music</h1>
    <p class="hero-subtext">
    Dive into soundscapes that move your soul.<br />
    Experience rhythm, emotion, and energy like never before.</p>
    <a href="https://www.youtube.com/watch?v=K4DyBUG242c" class="head-play-btn video-popup">
      <i class='bx bx-play'></i>
    </a>
  
  </div>
</section>
  
<!--Featured Tracks-->

<section class="py-5">

  <div class="container">
    <h2 class="section-title mb-4 border-bottom pb-2 fs-5">Latest Music</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-4">

      <!-- latest Music -->
      



<?php while ($row = $music->fetch_assoc()): ?>
  <div class="col">
  <div class="track-card text-center">
    <div class="track-cover position-relative">
      <a href="user/play_music.php?id=<?php echo htmlspecialchars($row['id']); ?>">
      <img src="./uploads/<?php echo htmlspecialchars($row['image']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($row['title']); ?>" width="60">
      </a>
      <!-- Play Button triggers JS to play audio -->
      <button class="play-btn position-absolute top-50 start-50 translate-middle" onclick="playAudio(this)">
        <i class="bi bi-play-circle-fill fs-2" style="color:white;"></i>
      </button>

      <!-- Hidden audio element -->
      
      <audio preload="auto" class="track-audio">
        <source src="./uploads/<?php echo htmlspecialchars($row['file']); ?>" type="audio/mpeg">
        Your browser does not support the audio element.
      </audio>
      
    </div>

    <h6 class="mt-2 fw-bold"><?php echo htmlspecialchars($row['title']); ?></h6>
    <p class="text-muted small">Genre: <?php echo htmlspecialchars($row['genre']); ?> by <?php echo htmlspecialchars($row['artist']); ?></p>
  </div>
</div>
<?php endwhile; ?>
    </div>
  </div>
  
  

      <!-- latest video -->

<!-- latest video -->

<div class="container mt-5">
  <h2 class="section-title mb-4 border-bottom pb-2 fs-5">Latest Videos</h2>
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-4">
    
    <?php while ($row = $video->fetch_assoc()): ?>
    <div class="col">
      <div class="track-card text-center">
        <div class="track-cover position-relative">
          <a href="user/play_video.php?id=<?php echo htmlspecialchars($row['id']); ?>">
            <img src="uploads/video_thumbnails/<?php echo htmlspecialchars($row['image']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($row['title']); ?>" width="100%">
          </a>
        </div>
        
        <h6 class="mt-2 fw-bold"><?php echo htmlspecialchars($row['title']); ?></h6>
        <p class="text-muted small">Genre: <?php echo htmlspecialchars($row['genre']); ?> by <?php echo htmlspecialchars($row['artist']); ?></p>
      </div>
    </div>
    <?php endwhile; ?>

  </div>
</div>


    </div>
  </div>
</section>

<!--Youtube Videos-->
<section class="youtube-spad">

  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mb-5">
        <div class="section-title">
          <h2 class="text-black">Songs</h2>
        </div>
      </div>
    </div>

    <div class="row">
      <!-- Video Card 1 -->
      <?php while ($row = $youtube->fetch_assoc()): ?>

  <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
    <div class="youtube-card" style="background-image: url('uploads/video_thumbnails/<?php echo htmlspecialchars($row['image']); ?>');">
      <a href="user/play_video.php?id=<?php echo htmlspecialchars($row['id']); ?>">
        <button class="play-btn position-absolute top-50 start-50 translate-middle">
          <i class="bi bi-play-circle-fill fs-2 text-white"></i>
        </button>
      </a>
    </div>
    <div class="youtube__item__text text-white text-center mt-3">
      <h4><?php echo htmlspecialchars($row['title']); ?></h4>
    </div>
  </div>
<?php endwhile; ?>

    </div>
  </div>
</section>

<!---service items-->

<section>
  <div class="container-fluid">
    <div class="row">
      
      <!-- Left side with background image -->
      <div class="col-lg-6 p-0">
        <div class="services__left" style="background-image: url('sound-pics/service-left.jpg'); background-size: cover; background-position: center; height: 644px;">
          <a href="https://www.youtube.com/watch?v=K4DyBUG242c" class="head-play-btn video-popup" style="justify-content: center;">
            <i class='bx bx-play'></i>
          </a>
        </div>
      </div>

      <!-- Right side with services -->
      <div class="col-lg-6 p-0">
        <div class="row g-0">

          <div class="col-md-6">
            <div class="service__item deep-bg">
              <h3>Safe for YouTube & More</h3>
              <p>All tracks are cleared for YouTube, TikTok, Instagram, and other major platforms — forever, even if you cancel.</p>
            </div>
          </div>

          <div class="col-md-6">
            <div class="service__item">
              <h3>High-Quality Audio</h3>
              <p>Professionally produced, broadcast-ready music designed to elevate your content.</p>
            </div>
          </div>

          <div class="col-md-6">
            <div class="service__item">
              <h3>Use Forever</h3>
              <p>All plans include a lifetime license — your music stays cleared, even after cancellation.</p>
            </div>
          </div>

          <div class="col-md-6">
            <div class="service__item deep-bg">
              <h3>Global Access</h3>
              <p>Access your music anytime, anywhere — made for creators around the world.</p>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!---Popular Music Searches-->

<section class="music-searches" style="margin-top: 100px; margin-bottom: 200px;">
  <div class="container">
    <h2>Popular royalty-free music searches</h2>
    <div class="row row-cols-2 row-cols-md-4 g-2">

      <a href="cool-music.html" class="text-decoration-none" style="color: white;"><div class="col">Cool</div></a>
<a href="cinematic-music.html" class="text-decoration-none" style="color: white;"><div class="col">Cinematic</div></a>
<a href="positive-music.html" class="text-decoration-none" style="color: white;"><div class="col">Positive</div></a>
<a href="calm.html" class="text-decoration-none" style="color: white;"><div class="col">Calm</div></a>
<a href="energizing-music.html" class="text-decoration-none" style="color: white;"><div class="col">Energizing</div></a>
<a href="Action.html" class="text-decoration-none" style="color: white;"><div class="col">Action</div></a>
<a href="rock-music.html" class="text-decoration-none" style="color: white;"><div class="col">Rock</div></a>
<a href="folk-music.html" class="text-decoration-none" style="color: white;"><div class="col">Folk</div></a>
<a href="corperate-music.html" class="text-decoration-none" style="color: white;"><div class="col">Corporate</div></a>
<a href="happy-music.html" class="text-decoration-none" style="color: white;"><div class="col">Happy</div></a>
<a href="electronic-music.html" class="text-decoration-none" style="color: white;"><div class="col">Electronic</div></a>
<a href="ambient-music.html" class="text-decoration-none" style="color: white;"><div class="col">Ambient</div></a>
<a href="cool-music.html" class="text-decoration-none" style="color: white;"><div class="col">Cool</div></a>
<a href="cinematic-music.html" class="text-decoration-none" style="color: white;"><div class="col">Cinematic</div></a>
<a href="positive-music.html" class="text-decoration-none" style="color: white;"><div class="col">Positive</div></a>
<a href="calm.html" class="text-decoration-none" style="color: white;"><div class="col">Calm</div></a>
<a href="energizing-music.html" class="text-decoration-none" style="color: white;"><div class="col">Energizing</div></a>
<a href="Action.html" class="text-decoration-none" style="color: white;"><div class="col">Action</div></a>
<a href="rock-music.html" class="text-decoration-none" style="color: white;"><div class="col">Rock</div></a>
<a href="folk-music.html" class="text-decoration-none" style="color: white;"><div class="col">Folk</div></a>
<a href="corperate-music.html" class="text-decoration-none" style="color: white;"><div class="col">Corporate</div></a>
<a href="happy-music.html" class="text-decoration-none" style="color: white;"><div class="col">Happy</div></a>
<a href="electronic-music.html" class="text-decoration-none" style="color: white;"><div class="col">Electronic</div></a>
<a href="ambient-music.html" class="text-decoration-none" style="color: white;"><div class="col">Ambient</div></a>
<a href="cool-music.html" class="text-decoration-none" style="color: white;"><div class="col">Cool</div></a>
<a href="cinematic-music.html" class="text-decoration-none" style="color: white;"><div class="col">Cinematic</div></a>
<a href="positive-music.html" class="text-decoration-none" style="color: white;"><div class="col">Positive</div></a>
<a href="calm.html" class="text-decoration-none" style="color: white;"><div class="col">Calm</div></a>


    </div>
  </div>
</section>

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

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  let currentAudio = null;
  let currentButton = null;

  function playAudio(button) {
    const card = button.closest('.track-cover');
    const audio = card.querySelector('audio');
    const icon = button.querySelector('i');

    // Pause currently playing audio if it's not the same one
    if (currentAudio && currentAudio !== audio) {
      currentAudio.pause();
      currentAudio.currentTime = 0;

      if (currentButton) {
        const prevIcon = currentButton.querySelector('i');
        prevIcon.classList.remove('bi-pause-circle-fill');
        prevIcon.classList.add('bi-play-circle-fill');
      }
    }

    // Toggle play/pause
    if (audio.paused) {
      audio.play();
      icon.classList.remove('bi-play-circle-fill');
      icon.classList.add('bi-pause-circle-fill');
      currentAudio = audio;
      currentButton = button;
    } else {
      audio.pause();
      icon.classList.remove('bi-pause-circle-fill');
      icon.classList.add('bi-play-circle-fill');
      currentAudio = null;
      currentButton = null;
    }

    // Reset icon when track ends
    audio.onended = () => {
      icon.classList.remove('bi-pause-circle-fill');
      icon.classList.add('bi-play-circle-fill');
      currentAudio = null;
      currentButton = null;
    };
  }
</script>

<script>
  let currentVideo = null;
  let currentVideoBtn = null;

  function playVideo(button) {
    const card = button.closest('.track-cover');
    const video = card.querySelector('video');
    const icon = button.querySelector('i');

    // Pause currently playing video if it's not the same
    if (currentVideo && currentVideo !== video) {
      currentVideo.pause();
      currentVideo.currentTime = 0;
      currentVideo.classList.add('d-none');

      if (currentVideoBtn) {
        const prevIcon = currentVideoBtn.querySelector('i');
        prevIcon.classList.remove('bi-pause-circle-fill');
        prevIcon.classList.add('bi-play-circle-fill');
      }
    }

    if (video.paused) {
      video.classList.remove('d-none');
      video.play();
      icon.classList.remove('bi-play-circle-fill');
      icon.classList.add('bi-pause-circle-fill');
      currentVideo = video;
      currentVideoBtn = button;
    } else {
      video.pause();
      icon.classList.remove('bi-pause-circle-fill');
      icon.classList.add('bi-play-circle-fill');
      currentVideo = null;
      currentVideoBtn = null;
    }

    video.onended = () => {
      icon.classList.remove('bi-pause-circle-fill');
      icon.classList.add('bi-play-circle-fill');
      video.classList.add('d-none');
      currentVideo = null;
      currentVideoBtn = null;
    };
  }
</script>



</body>
</html>
