<?php
include '../includes/db.php'; 
session_start(); 
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../user/login.php");
    exit();
}

$getAllAdmins = $conn->query("SELECT * FROM users WHERE is_admin = 1 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Manage Admins</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet" />
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../assets/css/black-dashboard.css?v=1.0.0" rel="stylesheet" />
  <link href="../assets/demo/demo.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<style>
.wrapper { height: 10px !important; }
.main_2 {
  width: 80%;
  margin: 0 auto;
  margin-left: 300px;
  padding-top: 100px;
  min-height: calc(100vh - 100px);
}
.table thead tr th { color: white; font-size: 17px; }
.status-active { color: green; font-weight: bold; }
.status-inactive { color: red; font-weight: bold; }
.btn-danger { padding: 5px 10px; font-size: 14px; }
</style>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <?php include '../includes/admin_sidebar.php'; ?>

    <!-- Navbar -->
    <?php include '../includes/admin_header.php'; ?>

    <!-- Content -->
    <div class="main_2">
        <h2>Manage Admins</h2>
        <a href="add_admin.php" class="btn btn-success mb-3">Add New Admin</a>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($getAllAdmins->num_rows > 0): ?>
            <?php while ($row = $getAllAdmins->fetch_assoc()): ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo htmlspecialchars($row['address']); ?></td>
                <td class="actions">
                  <?php if ($row['id'] != 1): ?>
                    <a href="edit_admin.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">Edit</a>
                    <a href="delete_user.php?id=<?php echo $row['id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this admin?');" 
                       class="btn btn-sm btn-danger">Delete</a>
                  <?php else: ?>
                    <span class="text-muted">Protected</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7">No admin users found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Footer -->
    <?php include '../includes/admin_footer.php'; ?>
  </div>

  <!-- JS -->
  <?php include '../includes/js.php'; ?>
</body>
</html>
