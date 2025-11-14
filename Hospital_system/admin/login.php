<?php
session_start();
require '../config/db.php';

if ($_POST) {
    $name = trim($_POST['name']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE CONCAT(first_name, ' ', surname) = ? AND role = 'admin'");
    $stmt->execute([$name]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['role'] = 'admin';
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid admin credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
 <link rel="stylesheet" href="/hospital_system/assets/css/style.css"/>
</head>
<body class="admin-bg">
  <div class="text-center mb-4">
  <img src="/hospital_system/assets/images/logo.png" alt="Hospital Logo" class="logo-img" style="height: 60px;.>
 </div>
   <div class="text-center mb-4">
  <h3 class="hospital-name text-primary">KOF's Medical Center</h3>
  <p class="hospital-tagline text-muted">Healthcare with Compassion</p>
</div>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow bg-secondary text-white">
        <div class="card-header bg-danger text-center">
          <h4>Admin Login</h4>
        </div>
        <div class="card-body">
          <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>
          <form method="POST">
            <div class="mb-3">
              <label>Admin Name</label>
              <input type="text" name="name" class="form-control" placeholder="" required/>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required/>
            </div>
            <button type="submit" class="btn btn-warning w-100">Login as Admin</button>
          </form>
          <div class="text-center mt-4">
  <a href="/hospital_system/home.php" class="btn btn-outline-secondary btn-sm">
    Back to Home
  </a>
</div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  // Slide navbar down when page loads
  window.addEventListener('load', function() {
    setTimeout(function() {
      const navbar = document.querySelector('.navbar');
      if (navbar) {
        navbar.classList.add('scrolled');
      }
    }, 100);
  });

  // Add glow when scrolling
  window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (navbar) {
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }
  });
</script>
</body>
</html>