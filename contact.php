<?php

include 'includes/db.php'; 
session_start(); 

if (!isset($_SESSION['user_name'])) {
    header("Location: user/login.php");
    exit();
}

$user_id = $_SESSION['user_id'] ?? null; 
$user_name = $_SESSION['user_name'] ?? 'Guest'; 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);

  
    $sql = "INSERT INTO contact (name, email, message) VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Message sent successfully!');</script>";
    } else {
        echo "<script>alert('Error: Could not send message.');</script>";
    }
}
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
      top: 0;
      width: 100%;
      background-color: rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(10px);
      z-index: 1040;
    }

/* Content section */
.main-banner {
  background-image: url('2.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  min-height: 100vh;
  width: 100%;
  padding-top: 140px; 
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-start;
  position: relative;
}

.nav-link,
.topbar-link {
  color: #fff !important;
  font-size: 14px;
  transition: 0.3s ease;
}

.nav-link:hover,
.topbar-link:hover {
  color: #00ffff !important;
}

.form-container {
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(15px);
  border-radius: 20px;
  padding: 40px;
  width: 90%;
  max-width: 500px;
  margin-top: 30px;
  box-shadow: 0 0 25px rgba(2, 2, 2, 0.2);
  color: white;
}

.form-container h2 {
  text-align: center;
  color: #000;
  margin-bottom: 30px;
  font-size: 26px;
  letter-spacing: 1px;
}

input, textarea {
  width: 100%;
  padding: 14px;
  margin-bottom: 20px;
  background: rgba(255, 255, 255, 0.07);
  border: 2px solid #00ffff88;
  border-radius: 10px;
  color: #000;
  font-size: 14px;
  transition: all 0.3s ease;
}

input::placeholder,
textarea::placeholder {
  color: #000;
}

input:focus, textarea:focus {
  outline: none;
  border-color: #00ffff;
  box-shadow: 0 0 10px #00ffff88;
}

textarea {
  resize: vertical;
}

button {
  width: 100%;
  padding: 14px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(45deg, #00ffff, #0088ff);
  color: #000;
  font-weight: bold;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s ease;
}

button:hover {
  transform: scale(1.05);
  box-shadow: 0 0 15px #00ffff;
}
</style>

<body>

  <!-- Background Banner -->
  <section class="main-banner">

    <!-- Topbar -->
    <div class="topbar d-flex justify-content-between align-items-center py-2 px-4 text-white fixed-top w-100">
      <!-- Left: Social Icons -->
      <div class="social-icons d-flex gap-3">
        <i class="bi bi-facebook"></i>
        <i class="bi bi-instagram"></i>
        <i class="bi bi-twitter"></i>
        <i class="bi bi-google"></i>
      </div>

      <!-- Right: Auth Links -->
      <div class="auth-links text-end">
        <a href="./user/logout.php" class="topbar-link text-white text-decoration-none me-3">Logout</a>
        <span>|</span>
        <a href="#" class="topbar-link text-white text-decoration-none mx-3">
          <?php echo htmlspecialchars($user_name); ?>
        </a>
        <span>|</span>
        <a href="#" class="topbar-link text-white text-decoration-none ms-3">
          <i class="bi bi-bell"></i> Cart
        </a>
      </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg mt-5 pt-4">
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
            <li class="nav-item d-lg-none"><a class="nav-link" href="../browse-music/free-music.html">Free Music</a></li>
            <li class="nav-item"><a class="nav-link" href="./browse-music/browse_music.php">Browse Music</a></li>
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

    <!-- Contact Form -->
    <div class="form-container">
      <h2>Contact Us</h2>
      <form action="contact.php" method="POST">
        <input type="text" name="name">
        <input type="email" name="email">
        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>
  </section>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
