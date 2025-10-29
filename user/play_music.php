<?php 
include '../includes/db.php';
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: ../user/login.php");
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'Guest';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$music = $conn->query("SELECT * FROM music WHERE id = $id")->fetch_assoc();

if (!$music) {
    echo '<div class="alert alert-danger">Music not found.</div>';
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $user_id = $_SESSION['user_id'] ?? 0;
    $rating = intval($_POST['rating'] ?? 0);
    $review = trim($_POST['review_text'] ?? '');

    if ($user_id && $rating && $review !== '') {
        $query = $conn->prepare("INSERT INTO reviews (user_id, content_type, content_id, rating, review) VALUES (?, 'music', ?, ?, ?)");
        $query->bind_param("iiis", $user_id, $id, $rating, $review);
        $query->execute();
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
  <link rel="stylesheet" href="../browse-music/music.css" />

</head>
    <style>
      .main_2 {
        height: auto;
        width: 100%;
        margin-top: 40px;
      }
      .star {
        font-size: 24px;
        color: #ccc;
        cursor: pointer;
      }
      .star.hover,
      .star.selected {
        color: gold;
      }
      .main-content {
        width: 100%;
      }
      .left-section{
        display: flex ;
        flex-direction: column;
        justify-content: center;
        align-items: center;
      }
      .left-section img{
        width: 600px;
        height: 450px;
      }
      .left-section audio{
        width: 600px;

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
</head>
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
          <img src="../browse-music/music-pics/logo.png" alt="main-navbar" height="50" class="me-2" />
        </a>

        <button
          class="navbar-toggler text-white"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#main-navbar"
          aria-controls="main-navbar"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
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
          <li class="list-group-item dropdown">
            <a
              class="dropdown-toggle d-flex align-items-center justify-content-between"
              href="#"
              data-bs-toggle="dropdown"
            >
              <span><i class="bx bx-music me-2"></i> Genre</span>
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

          <li class="list-group-item dropdown">
            <a
              class="dropdown-toggle d-flex align-items-center justify-content-between"
              href="#"
              data-bs-toggle="dropdown"
            >
              <span><i class="bx bx-happy me-2"></i> Mood</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end w-100">
              <li><a class="dropdown-item" href="#">Happy</a></li>
              <li><a class="dropdown-item" href="#">Sad</a></li>
              <li><a class="dropdown-item" href="#">Energetic</a></li>
            </ul>
          </li>

          <li class="list-group-item dropdown">
            <a
              class="dropdown-toggle d-flex align-items-center justify-content-between"
              href="#"
              data-bs-toggle="dropdown"
            >
              <span><i class="bx bx-brush me-2"></i> Theme</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end w-100">
              <li><a class="dropdown-item" href="#">Corporate</a></li>
              <li><a class="dropdown-item" href="#">Wedding</a></li>
            </ul>
          </li>

          <li class="list-group-item dropdown">
            <a
              class="dropdown-toggle d-flex align-items-center justify-content-between"
              href="#"
              data-bs-toggle="dropdown"
            >
              <span><i class="bx bx-guitar-amp me-2"></i> Instrument</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end w-100">
              <li><a class="dropdown-item" href="#">Guitar</a></li>
              <li><a class="dropdown-item" href="#">Piano</a></li>
            </ul>
          </li>

          <li class="list-group-item dropdown">
            <a
              class="dropdown-toggle d-flex align-items-center justify-content-between"
              href="#"
              data-bs-toggle="dropdown"
            >
              <span><i class="bx bx-bar-chart me-2"></i> Energy Level</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end w-100">
              <li><a class="dropdown-item" href="#">Low</a></li>
              <li><a class="dropdown-item" href="#">Medium</a></li>
              <li><a class="dropdown-item" href="#">High</a></li>
            </ul>
          </li>

          <li class="list-group-item dropdown">
            <a
              class="dropdown-toggle d-flex align-items-center justify-content-between"
              href="#"
              data-bs-toggle="dropdown"
            >
              <span><i class="bx bx-time me-2"></i> Duration</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end w-100">
              <li><a class="dropdown-item" href="#">0–1 min</a></li>
              <li><a class="dropdown-item" href="#">1–3 min</a></li>
              <li><a class="dropdown-item" href="#">3+ min</a></li>
            </ul>
          </li>

          <li class="list-group-item">
            <i class="bx bx-music-note me-2"></i> Free Music Only
          </li>
        </ul>
      </aside>

      <main class="main-content">
        <div class="main_2">
          <h2>Music</h2>

          <div class="music-detail-wrapper">
            <!-- LEFT SIDE: Image + Music File -->
            <div class="left-section">
              <?php if ($music['image']): ?>
                <img src="../uploads/<?php echo htmlspecialchars($music['image']); ?>" alt="Music Image" class="audia_img" />
              <?php else: ?>
                <p>No image available.</p>
              <?php endif; ?>

              <?php if ($music['file']): ?>
                <audio controls class="audio">
                  <source src="../uploads/<?php echo htmlspecialchars($music['file']); ?>" type="audio/mpeg" />
                  Your browser does not support the audio element.
                </audio>
              <?php else: ?>
                <p>No music file available.</p>
              <?php endif; ?>
            </div>

            <!-- RIGHT SIDE: Music Details -->
            <div class="right-section">
              <table class="table table-bordered table-striped">
                <tr>
                  <th>Title</th>
                  <td><?php echo htmlspecialchars($music['title']); ?></td>
                </tr>
                <tr>
                  <th>Album</th>
                  <td><?php echo htmlspecialchars($music['album']); ?></td>
                </tr>
                <tr>
                  <th>Artist</th>
                  <td><?php echo htmlspecialchars($music['artist']); ?></td>
                </tr>
                <tr>
                  <th>Genre</th>
                  <td><?php echo htmlspecialchars($music['genre']); ?></td>
                </tr>
                <tr>
                  <th>Year</th>
                  <td><?php echo htmlspecialchars($music['year']); ?></td>
                </tr>
                <tr>
                  <th>Language</th>
                  <td><?php echo htmlspecialchars($music['language']); ?></td>
                </tr>
              </table>

              <!-- Rating Form -->
              <div class="rating-section mt-3">
                <form method="POST">
                  <label class="form-label">Your Rating:</label>
                  <div class="stars mb-2">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                      <i class="fa fa-star star" data-rating="<?= $i ?>"></i>
                    <?php endfor; ?>
                  </div>
                  <input type="hidden" name="rating" id="ratingValue" value="0" />
                  <div class="mb-2">
                    <textarea
                      class="form-control"
                      name="review_text"
                      placeholder="Write your review..."
                      required
                    ></textarea>
                  </div>
                  <button type="submit" name="submit_review" class="btn btn-primary">Add Review</button>
                </form>
              </div>

              <?php
              $stmt = $conn->prepare("SELECT r.rating, r.review, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.content_type = 'music' AND r.content_id = ?");
              $stmt->bind_param("i", $id);
              $stmt->execute();
              $result = $stmt->get_result();
              ?>
              <h5 class="mt-4"><?php echo $result->num_rows; ?> Review<?php echo $result->num_rows !== 1 ? 's' : ''; ?></h5>
              <?php while ($row = $result->fetch_assoc()): ?>
                <div class="card my-2">
                  <div class="card-body">
                    <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                    <div>
                      <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa fa-star <?php echo $i <= $row['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                      <?php endfor; ?>
                    </div>
                    <p class="mt-1"><?php echo htmlspecialchars($row['review']); ?></p>
                  </div>
                </div>
              <?php endwhile; ?>
            </div>
          </div>
        </div>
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


<script>
    // JavaScript to handle star rating UI interaction
    const stars = document.querySelectorAll('.star');
    const ratingInput = document.getElementById('ratingValue');

    stars.forEach(star => {
      star.addEventListener('click', () => {
        const rating = star.getAttribute('data-rating');
        ratingInput.value = rating;

        stars.forEach(s => {
          s.classList.remove('selected');
          if (s.getAttribute('data-rating') <= rating) {
            s.classList.add('selected');
          }
        });
      });

      star.addEventListener('mouseover', () => {
        const rating = star.getAttribute('data-rating');
        stars.forEach(s => {
          s.classList.remove('hover');
          if (s.getAttribute('data-rating') <= rating) {
            s.classList.add('hover');
          }
        });
      });

      star.addEventListener('mouseout', () => {
        stars.forEach(s => {
          s.classList.remove('hover');
        });
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>