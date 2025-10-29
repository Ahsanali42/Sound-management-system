<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../includes/header.php';

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
$name = $user['name'];
$phone = $user['phone'];
$address = $user['address'];
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    if (!$name) $error = 'Name is required.';
    if (!$error) {
        $conn->query("UPDATE users SET name='$name', phone='$phone', address='$address' WHERE id=$user_id");
        $_SESSION['user_name'] = $name;
        $success = 'Profile updated.';
    }
    if (!empty($_POST['password'])) {
        if (strlen($_POST['password']) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $conn->query("UPDATE users SET password='$hash' WHERE id=$user_id");
            $success = 'Password updated.';
        }
    }
}
?>
<h2>My Profile</h2>
<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<form method="post" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>">
  </div>
  <div class="col-md-12">
    <label class="form-label">Address</label>
    <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($address); ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">New Password</label>
    <input type="password" name="password" class="form-control">
    <small class="text-muted">Leave blank to keep current password.</small>
  </div>
  <div class="col-12">
    <button class="btn btn-success">Update Profile</button>
  </div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?> 