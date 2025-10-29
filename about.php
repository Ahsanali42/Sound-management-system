<?php

include 'includes/db.php';
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: user/login.php");
    exit();
}
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Soundwave Navbar</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
  <!-- Boxicons -->
  <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
  <!-- Font Awesome 6 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500&family=Poiret+One&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
  <link rel="stylesheet" href="custom.css">
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      width: 100%;
      font-family: 'Poppins', sans-serif;
      background: #000;
      color: #fff;
    }

    .topbar {
      position: fixed;
      top: 0;
      width: 100%;
      height: 45px;
      background-color: rgba(255, 106, 193, 0.7);
      z-index: 1050;
    }

    .navbar {
      position: fixed;
      top: 45px;
      width: 100%;
      background-color: rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(10px);
      z-index: 1040;
    }

    .main-banner {
      background-image: url('2.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      min-height: 100vh;
      width: 100%;
      padding-top: 130px;
    }

    .topbar-link,
    .nav-link {
      color: #fff !important;
      font-size: 14px;
      transition: 0.3s;
    }

    .topbar-link:hover,
    .nav-link:hover {
      color: #00ffff !important;
    }

    .floating-contact {
      position: fixed;
      top: 110px;
      right: 20px;
      font-size: 14px;
      color: #00ffff;
      text-decoration: none;
      background: rgba(255,255,255,0.05);
      padding: 8px 14px;
      border-radius: 8px;
      border: 1px solid #00ffff55;
      transition: 0.3s ease;
      z-index: 999;
    }

    .floating-contact:hover {
      background: rgba(0,255,255,0.1);
      box-shadow: 0 0 10px #00ffff88;
    }

    header {
      padding: 30px;
      text-align: center;
    }

    header h1 {
      color: #00ffff;
      font-size: 36px;
      margin-bottom: 10px;
      font-family: 'Dancing Script', cursive;
    }

    header p {
      color: #ccc;
      font-size: 16px;
    }

    .about-section {
      max-width: 1000px;
      margin: 0 auto;
      padding: 40px 20px;
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 20px;
      backdrop-filter: blur(15px);
      box-shadow: 0 0 25px rgba(0, 255, 255, 0.1);
      margin-bottom: 50px;
    }

    .about-section h2 {
      color: #00ffff;
      font-size: 28px;
      margin-bottom: 20px;
      text-align: center;
    }

    .about-section p {
      font-size: 16px;
      line-height: 1.6;
      color: #ddd;
      text-align: center;
    }

    .team-section {
      text-align: center;
      padding-bottom: 50px;
    }

    .team-section h2 {
      color: #00ffff;
      font-size: 28px;
      margin-bottom: 30px;
    }

    .team-grid {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
    }

    .team-member {
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      padding: 20px;
      width: 200px;
      transition: transform 0.3s ease;
    }

    .team-member:hover {
      transform: translateY(-10px);
      box-shadow: 0 0 15px #00ffff99;
    }

    .team-member i {
      font-size: 40px;
      color: #00ffff;
      margin-bottom: 10px;
    }

    .team-member h3 {
      margin: 10px 0 5px;
      color: #fff;
      font-size: 18px;
    }

    .team-member p {
      font-size: 14px;
      color: #aaa;
    }

    @media (max-width: 600px) {
      .team-grid {
        flex-direction: column;
        align-items: center;
      }

      .floating-contact {
        top: auto;
        bottom: 20px;
      }
    }
    body, html {
  margin: 0;
  padding: 0;
  height: 100%;
  width: 100%;
  font-family: 'Poppins', sans-serif;
  background: #0d0d0d;
  color: #fff;
}

.main-banner {
  background-image: linear-gradient(to bottom, rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('2.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  min-height: 100vh;
  width: 100%;
  padding-top: 130px;
}

.about-section,
.team-member {
  background: rgba(10, 10, 10, 0.75);
  border: 1px solid rgba(0, 255, 255, 0.1);
  backdrop-filter: blur(12px);
  border-radius: 20px;
  box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
  transition: 0.3s ease;
}

.team-member:hover {
  transform: translateY(-10px);
  box-shadow: 0 0 25px #00ffff;
}

.about-section p,
.team-member p {
  color: #ccc;
}

header h1,
.about-section h2,
.team-section h2,
.team-member h3 {
  color: #00ffff;
}

/* Floating Contact Button */
.floating-contact {
  position: fixed;
  top: 110px;
  right: 20px;
  font-size: 14px;
  color: #00ffff;
  background: rgba(0, 0, 0, 0.6);
  padding: 8px 14px;
  border-radius: 8px;
  border: 1px solid #00ffff55;
  transition: 0.3s ease;
  z-index: 999;
}

.floating-contact:hover {
  background: rgba(0,255,255,0.2);
  box-shadow: 0 0 10px #00ffff88;
}
  </style>
</head>
<body>

  <!-- Main Section -->
  <section class="main-banner">

    <!-- Topbar -->
    <div class="topbar d-flex justify-content-between align-items-center px-4 text-white">
      <div class="social-icons d-flex gap-3">
        <i class="bi bi-facebook"></i>
        <i class="bi bi-instagram"></i>
        <i class="bi bi-twitter"></i>
        <i class="bi bi-google"></i>
      </div>
      <div class="auth-links text-end">
        <a href="./user/logout.php" class="topbar-link me-3">Logout</a>
        <span>|</span>
        <a href="#" class="topbar-link mx-3"><?php echo htmlspecialchars($user_name); ?></a>
        <span>|</span>
        <a href="#" class="topbar-link ms-3"><i class="bi bi-bell"></i> Cart</a>
      </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
      <div class="container-fluid px-4">
        <a class="navbar-brand text-white fw-bold" href="#">
          <img src="sound-pics/logo.png" alt="logo" height="50" class="me-2">
        </a>
        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#main-navbar">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="main-navbar">
          <ul class="navbar-nav gap-3">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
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

    <!-- Header -->
    <header>
      <h1>About Sound Waves</h1>
      <p>Where technology meets rhythm — crafting immersive sound experiences worldwide.</p>
    </header>

    <!-- About Section -->
    <section class="about-section">
      <h2>Our Vision</h2>
      <p>
        At Sound Waves, we're passionate about pushing the boundaries of audio innovation.
        From futuristic headphones and AI-driven mixing tools to unforgettable soundstage events,
        we bring sonic dreams to life. Our team merges art, science, and tech into one beat-driven ecosystem.
      </p>
    </section>

    <!-- Team Section -->
    <section class="team-section">
      <h2>Meet the Team</h2>
      <div class="team-grid">
        <div class="team-member">
          <i class="fas fa-user-astronaut"></i>
          <h3>Alex Nova</h3>
          <p>Founder & Creative Director</p>
        </div>
        <div class="team-member">
          <i class="fas fa-headphones"></i>
          <h3>Echo Wave</h3>
          <p>Lead Sound Engineer</p>
        </div>
        <div class="team-member">
          <i class="fas fa-microchip"></i>
          <h3>RoboMix</h3>
          <p>AI Systems Architect</p>
        </div>
        <div class="team-member">
          <i class="fas fa-globe"></i>
          <h3>Luna Sky</h3>
          <p>Global Events Manager</p>
        </div>
      </div>
    </section>
  </section>
  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
