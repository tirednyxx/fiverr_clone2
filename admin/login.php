<?php
session_start();
require_once '../classloader.php';

// Redirect if already logged in as admin or fiverr_administrator
if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'fiverr_administrator'])) {
  header("Location: index.php");
  exit();
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loginAdminBtn'])) {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';

  $user = $userObj->getUserByEmail($email);

  if ($user && $password === $user['password'] && in_array($user['role'], ['admin', 'fiverr_administrator'])) {

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['message'] = "Welcome, Admin!";
    $_SESSION['status'] = "200";
    header("Location: index.php");
    exit();
  } else {
    $_SESSION['message'] = "Invalid credentials or role.";
    $_SESSION['status'] = "400";
  }
}
?>


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Admin Login</h3>
            <a href="../index.php" class="btn btn-sm btn-outline-light">Home</a>
          </div>

          <form method="POST">
            <div class="card-body">
              <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['status'] === "200" ? 'success' : 'danger'; ?>">
                  <?php echo $_SESSION['message']; ?>
                </div>
                <?php unset($_SESSION['message'], $_SESSION['status']); ?>
              <?php endif; ?>

              <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <input type="submit" name="loginAdminBtn" class="btn btn-dark btn-block" value="Login">

              <div class="text-center mt-3">
                <a href="../index.php" class="btn btn-outline-secondary">← Back to Home</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
