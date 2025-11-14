<?php
session_start();
require '../config/db.php';
$message = '';

if ($_POST) {
    $first_name = trim($_POST['first_name']);
    $surname = trim($_POST['surname']);
    $dob = $_POST['dob'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (first_name, surname, dob, password, role) VALUES (?, ?, ?, ?, 'user')");
    if ($stmt->execute([$first_name, $surname, $dob, $password])) {
        $message = "Registration successful! You can now log in.";
    } else {
        $message = "Error occurred.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register - Hospital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
 <link rel="stylesheet" href="/hospital_system/assets/css/style.css"/>
</head>
<body class="user-bg">
  <div class="text-center mb-5">
  <img src="/hospital_system/assets/images/logo.png" alt="Hospital Logo" class="logo-img" style="height: 60px;">
</div>
<div class="text-center mb-4">
  <h3 class="hospital-name text-primary">KOF's Medical Center</h3>
  <p class="hospital-tagline text-muted">Healthcare with Compassion</p>
</div>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">
          <h4>User Registration</h4>
        </div>
        <div class="card-body">
          <form method="POST">
            <div class="mb-3">
              <label>First Name(s)</label>
              <input type="text" name="first_name" class="form-control" required/>
            </div>
            <div class="mb-3">
              <label>Surname</label>
              <input type="text" name="surname" class="form-control" required/>
            </div>
            <div class="mb-3">
              <label>Date of Birth</label>
              <input type="date" name="dob" class="form-control" required/>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required/>
            </div>
            <button type="submit" class="btn btn-success w-100">Register</button>
          </form>
          <p class="mt-3 text-center">
            Already registered? <a href="login.php">Login</a>
          </p>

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

<?php if ($message): ?>
<div id="popup" class="popup show">
  <div class="popup-content">
    <span class="close" onclick="document.getElementById('popup').classList.remove('show')">&times;</span>
    <p><?= $message ?></p>
  </div>
</div>
<?php endif; ?>

<script src="assets/js/script.js"></script>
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